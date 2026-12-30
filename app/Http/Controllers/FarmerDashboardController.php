<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Review;
use App\Notifications\PlatformNotification;
use App\Services\Notifier;
use App\Services\PaymentService;
use App\Services\SslCommerz;
use App\Services\WeatherService;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\AdviceRequest;
use App\Models\Message;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FarmerDashboardController extends Controller
{
    public function index()
    {
        $farmer = auth()->user();

        $cropsCount = Product::where('farmer_id', $farmer->id)->count();
        $approvedCrops = Product::where('farmer_id', $farmer->id)->where('status', 'approved')->count();
        $pendingCrops = Product::where('farmer_id', $farmer->id)->where('status', 'pending')->count();

        // Total sales revenue from this farmer's confirmed/shipped/delivered items
        $totalSales = OrderItem::where('farmer_id', $farmer->id)
            ->whereIn('item_status', ['confirmed', 'shipped', 'delivered'])
            ->sum('subtotal');

        $recentOrders = OrderItem::where('farmer_id', $farmer->id)
            ->with(['order.buyer', 'product'])
            ->latest()
            ->take(5)
            ->get();

        $recentAdvice = AdviceRequest::where('farmer_id', $farmer->id)
            ->with('expert')
            ->latest()
            ->take(3)
            ->get();

        $weatherDistrict = WeatherService::resolveDistrict($farmer->district);
        $weather = app(WeatherService::class)->forecast($weatherDistrict);

        return view('farmer.dashboard', compact(
            'weather', 'weatherDistrict',
            'farmer', 'cropsCount', 'approvedCrops', 'pendingCrops', 'totalSales', 'recentOrders', 'recentAdvice'
        ));
    }

    public function crops()
    {
        $crops = Product::where('farmer_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('farmer.crops.index', compact('crops'));
    }

    public function createCrop()
    {
        $categories = Category::all();
        return view('farmer.crops.create', compact('categories'));
    }

    public function storeCrop(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:1',
            'unit' => 'required|string|max:20', // kg, mon, sack, piece
            'stock' => 'required|numeric|min:1',
            'district' => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
            'harvest_date' => 'nullable|date',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ], [
            'image.required' => app()->getLocale() === 'bn'
                ? 'দয়া করে ফসলের একটি ছবি নির্বাচন করুন।'
                : 'Please select a crop image to upload.',
            'image.image' => app()->getLocale() === 'bn'
                ? 'আপলোড করা ফাইলটি অবশ্যই একটি বৈধ ছবি হতে হবে।'
                : 'The uploaded file must be a valid image.',
            'image.mimes' => app()->getLocale() === 'bn'
                ? 'ছবির ফরম্যাট অবশ্যই JPEG, PNG, JPG, WEBP অথবা GIF হতে হবে।'
                : 'Image format must be JPEG, PNG, JPG, WEBP, or GIF.',
            'image.max' => app()->getLocale() === 'bn'
                ? 'ছবির আকার ৫ মেগাবাইটের বেশি হতে পারবে না।'
                : 'Image size must not exceed 5MB.',
        ]);

        Storage::disk('public')->makeDirectory('crops');
        $imagePath = $request->file('image')->store('crops', 'public');

        if (!$imagePath || !Storage::disk('public')->exists($imagePath)) {
            return back()->withInput()->with('error', app()->getLocale() === 'bn'
                ? 'ছবিটি সংরক্ষণ করা যায়নি। আবার চেষ্টা করুন।'
                : 'Failed to store the crop image. Please try again.');
        }

        Product::create([
            'farmer_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'name_en' => $validated['name_en'],
            'name_bn' => $validated['name_bn'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'stock' => $validated['stock'],
            'district' => $validated['district'],
            'location' => $validated['location'] ?? null,
            'harvest_date' => $validated['harvest_date'] ?? null,
            'image' => $imagePath,
            'status' => 'pending', // Requires admin approval
        ]);

        $msg = app()->getLocale() === 'bn' 
            ? 'নতুন ফসলের তালিকা সফলভাবে জমা দেওয়া হয়েছে! প্রশাসকের অনুমোদনের পর তা বাজারে প্রদর্শিত হবে।' 
            : 'Crop listing submitted successfully! It will appear in the marketplace once approved by Admin.';

        return redirect()->route('farmer.crops')->with('success', $msg);
    }

    public function editCrop($id)
    {
        $crop = Product::where('farmer_id', auth()->id())->findOrFail($id);
        $categories = Category::all();
        return view('farmer.crops.edit', compact('crop', 'categories'));
    }

    public function updateCrop(Request $request, $id)
    {
        $crop = Product::where('farmer_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:1',
            'unit' => 'required|string|max:20',
            'stock' => 'required|numeric|min:0',
            'district' => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
            'harvest_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ], [
            'image.image' => app()->getLocale() === 'bn'
                ? 'আপলোড করা ফাইলটি অবশ্যই একটি বৈধ ছবি হতে হবে।'
                : 'The uploaded file must be a valid image.',
            'image.mimes' => app()->getLocale() === 'bn'
                ? 'ছবির ফরম্যাট অবশ্যই JPEG, PNG, JPG, WEBP অথবা GIF হতে হবে।'
                : 'Image format must be JPEG, PNG, JPG, WEBP, or GIF.',
            'image.max' => app()->getLocale() === 'bn'
                ? 'ছবির আকার ৫ মেগাবাইটের বেশি হতে পারবে না।'
                : 'Image size must not exceed 5MB.',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->makeDirectory('crops');
            $newImagePath = $request->file('image')->store('crops', 'public');
            if (!$newImagePath || !Storage::disk('public')->exists($newImagePath)) {
                return back()->withInput()->with('error', app()->getLocale() === 'bn'
                    ? 'নতুন ছবি সংরক্ষণ করা যায়নি। আবার চেষ্টা করুন।'
                    : 'Failed to store the new crop image. Please try again.');
            }
            if ($crop->image && Storage::disk('public')->exists($crop->image)) {
                Storage::disk('public')->delete($crop->image);
            }
            $crop->image = $newImagePath;
        }

        $crop->category_id = $validated['category_id'];
        $crop->name_en = $validated['name_en'];
        $crop->name_bn = $validated['name_bn'];
        $crop->description = $validated['description'] ?? $crop->description;
        $crop->price = $validated['price'];
        $crop->unit = $validated['unit'];
        $crop->stock = $validated['stock'];
        $crop->district = $validated['district'];
        $crop->location = $validated['location'] ?? $crop->location;
        $crop->harvest_date = $validated['harvest_date'] ?? $crop->harvest_date;

        // What the admin approved has changed (or was rejected), so it needs review again.
        // Price and stock changes alone keep the listing live.
        if ($crop->status !== 'pending'
            && ($crop->status === 'rejected' || $crop->isDirty(['name_en', 'name_bn', 'description', 'image', 'category_id']))) {
            $crop->status = 'pending';
            $crop->admin_notes = null;
        }
        $crop->save();

        $msg = app()->getLocale() === 'bn' ? 'ফসলের তথ্য আপডেট করা হয়েছে।' : 'Crop updated successfully.';
        return redirect()->route('farmer.crops')->with('success', $msg);
    }

    public function deleteCrop($id)
    {
        $crop = Product::where('farmer_id', auth()->id())->findOrFail($id);
        $crop->delete();

        $msg = app()->getLocale() === 'bn' ? 'ফসল মুছে ফেলা হয়েছে।' : 'Crop listing deleted.';
        return back()->with('success', $msg);
    }

    public function orders()
    {
        $orderItems = OrderItem::where('farmer_id', auth()->id())
            ->with(['order.buyer', 'product'])
            ->latest()
            ->paginate(12);

        return view('farmer.orders.index', compact('orderItems'));
    }

    public function updateOrderItemStatus(Request $request, $orderItemId)
    {
        $request->validate([
            'item_status' => 'required|in:pending,confirmed,shipped,delivered',
        ]);

        $existingItem = OrderItem::findOrFail($orderItemId);
        if ((int) $existingItem->farmer_id !== (int) auth()->id()) {
            abort(403, 'You are not authorized to update another farmer\'s order item.');
        }

        try {
            $changed = DB::transaction(function () use ($request, $orderItemId) {
                $orderItem = OrderItem::where('id', $orderItemId)
                    ->where('farmer_id', auth()->id())
                    ->lockForUpdate()
                    ->firstOrFail();

                $targetStatus = $request->item_status;

                if (!$orderItem->canTransitionTo($targetStatus)) {
                    throw new \Exception(app()->getLocale() === 'bn'
                        ? 'এই পণ্যের বর্তমান স্ট্যাটাস থেকে নির্বাচিত স্ট্যাটাসে পরিবর্তন করা যাবে না।'
                        : "Cannot transition item status from {$orderItem->item_status} to {$targetStatus}.");
                }

                $orderItem->item_status = $targetStatus;
                $isChanged = $orderItem->isDirty('item_status');
                $orderItem->save();

                if ($orderItem->order) {
                    $orderItem->order->syncOrderStatus();
                }

                return $isChanged ? $orderItem : null;
            });

            if ($changed) {
                Notifier::itemStatusChanged($changed);
            }

            $msg = app()->getLocale() === 'bn'
                ? 'আপনার ফসলের ডেলিভারি স্ট্যাটাস সফলভাবে আপডেট করা হয়েছে।'
                : 'Your crop item delivery status has been updated.';

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateOrderStatus(Request $request, $orderId)
    {
        $request->validate([
            'order_status' => 'required|in:pending,confirmed,shipped,delivered',
            'order_item_id' => 'nullable|integer',
        ]);

        if ($request->filled('order_item_id')) {
            $request->merge(['item_status' => $request->order_status]);
            return $this->updateOrderItemStatus($request, $request->order_item_id);
        }

        try {
            $changed = [];
            DB::transaction(function () use ($request, $orderId, &$changed) {
                $items = OrderItem::where('order_id', $orderId)
                    ->where('farmer_id', auth()->id())
                    ->lockForUpdate()
                    ->get();

                if ($items->isEmpty()) {
                    abort(404);
                }

                $targetStatus = $request->order_status;
                foreach ($items as $item) {
                    if ($item->item_status !== $targetStatus && $item->canTransitionTo($targetStatus)) {
                        $item->item_status = $targetStatus;
                        $item->save();
                        $changed[] = $item;
                    }
                }

                $items->first()->order?->syncOrderStatus();
            });

            foreach ($changed as $item) {
                Notifier::itemStatusChanged($item);
            }

            $msg = app()->getLocale() === 'bn' ? 'আপনার পণ্যের অর্ডার স্ট্যাটাস পরিবর্তন করা হয়েছে।' : 'Your order item status updated.';
            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function consultationPass()
    {
        $farmer = auth()->user();
        $gatewayEnabled = app(SslCommerz::class)->enabled();
        $payments = Payment::where('user_id', $farmer->id)
            ->where('purpose', 'consultation_pass')
            ->where('status', '!=', 'initiated')
            ->latest()
            ->take(5)
            ->get();

        return view('farmer.consultation.pass', compact('farmer', 'gatewayEnabled', 'payments'));
    }

    /**
     * Manual bKash/Nagad payment: the pass starts at once, and an admin verifies the TrxID
     * afterwards. Rejecting it takes the 7 days back.
     */
    public function processConsultationPass(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:bkash,nagad',
            'sender_phone' => 'required|string|max:20',
            'trx_id' => ['required', ...PaymentService::trxRules()],
        ], PaymentService::trxMessages());

        $farmer = auth()->user();
        $trxId = strtoupper($request->trx_id);

        DB::transaction(function () use ($request, $farmer, $trxId) {
            app(PaymentService::class)->extendPass($farmer);

            Payment::create([
                'user_id' => $farmer->id,
                'purpose' => 'consultation_pass',
                'amount' => PaymentService::PASS_PRICE,
                'payment_method' => $request->payment_method,
                'sender_phone' => $request->sender_phone,
                'trx_id' => $trxId,
                'status' => 'pending',
            ]);
        });

        Notifier::admins(new PlatformNotification(
            'TrxID যাচাই প্রয়োজন', 'TrxID needs verification',
            "{$farmer->name} পরামর্শ পাসের জন্য TrxID {$trxId} জমা দিয়েছেন।",
            "{$farmer->name} submitted TrxID {$trxId} for a consultation pass.",
            route('admin.payments', ['status' => 'pending'], false), 'fa-money-check-dollar',
        ));

        $expiry = $farmer->refresh()->session_expires_at->format('d M, Y h:i A');
        $msg = app()->getLocale() === 'bn'
            ? "অভিনন্দন! আপনার ৭ দিনের কৃষি পরামর্শ পাস সক্রিয় হয়েছে। মেয়াদ: {$expiry} পর্যন্ত।"
            : "Congratulations! Your 7-day consultation pass is now active until {$expiry}.";

        return redirect()->route('farmer.advice')->with('success', $msg);
    }

    /**
     * A farmer rates an expert who has answered them (one rating per expert, editable).
     */
    public function rateExpert(Request $request, int $id)
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $advice = AdviceRequest::where('farmer_id', auth()->id())
            ->where('status', 'answered')
            ->whereNotNull('expert_id')
            ->findOrFail($id);

        Review::updateOrCreate(['user_id' => auth()->id(), 'expert_id' => $advice->expert_id], $data);

        return back()->with('success', app()->getLocale() === 'bn'
            ? 'বিশেষজ্ঞকে রেটিং দেওয়ার জন্য ধন্যবাদ!'
            : 'Thank you for rating the expert!');
    }

    public function adviceRequests()
    {
        $farmer = auth()->user();
        $requests = AdviceRequest::where('farmer_id', $farmer->id)
            ->with('expert')
            ->latest()
            ->paginate(10);
        $myRatings = Review::where('user_id', $farmer->id)->whereNotNull('expert_id')->get()->keyBy('expert_id');

        return view('farmer.consultation.index', compact('requests', 'farmer', 'myRatings'));
    }

    public function askExpert()
    {
        $experts = User::where('role', 'expert')->where('is_verified', true)->get();
        return view('farmer.consultation.ask', compact('experts'));
    }

    public function storeAdviceRequest(Request $request)
    {
        $validated = $request->validate([
            'crop_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'expert_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'expert')->where('is_verified', true)],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('advice_queries', 'public');
        }

        $advice = AdviceRequest::create([
            'farmer_id' => auth()->id(),
            'expert_id' => $validated['expert_id'] ?? null,
            'crop_name' => $validated['crop_name'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'photo' => $photoPath,
            'status' => 'pending',
        ]);

        Notifier::send(
            $advice->expert_id
                ? $advice->expert
                : User::where('role', 'expert')->where('is_verified', true)->get(),
            new PlatformNotification(
                'কৃষকের নতুন প্রশ্ন', 'New question from a farmer',
                "{$advice->crop_name}: {$advice->title}",
                "{$advice->crop_name}: {$advice->title}",
                route('expert.queries.show', $advice->id, false), 'fa-clipboard-question', true,
            )
        );

        $msg = app()->getLocale() === 'bn' 
            ? 'আপনার প্রশ্নটি কৃষি বিশেষজ্ঞের কাছে সফলভাবে পাঠানো হয়েছে! উত্তর দেওয়ার সাথে সাথে আপনি দেখতে পাবেন।' 
            : 'Your consultation query has been sent to our agricultural experts!';

        return redirect()->route('farmer.advice')->with('success', $msg);
    }

    public function chat(Request $request)
    {
        $farmer = auth()->user();
        $experts = User::where('role', 'expert')
            ->where('is_verified', true)
            ->get()
            ->map(function (User $expert) use ($farmer) {
                $lastMsg = Message::where(function ($q) use ($farmer, $expert) {
                    $q->where('sender_id', $farmer->id)->where('receiver_id', $expert->id);
                })->orWhere(function ($q) use ($farmer, $expert) {
                    $q->where('sender_id', $expert->id)->where('receiver_id', $farmer->id);
                })->latest('created_at')->latest('id')->first();

                $expert->unread_count = Message::where('sender_id', $expert->id)
                    ->where('receiver_id', $farmer->id)
                    ->where('is_read', false)
                    ->count();
                $expert->last_message_preview = $lastMsg ? $lastMsg->message : null;
                $expert->last_message_at = $lastMsg ? $lastMsg->created_at : null;

                return $expert;
            });

        $selectedExpertId = $request->get('expert_id', optional($experts->first())->id);
        $selectedExpert = $selectedExpertId
            ? User::where('role', 'expert')->where('is_verified', true)->find($selectedExpertId)
            : null;

        return view('farmer.consultation.chat', compact('farmer', 'experts', 'selectedExpert'));
    }
}
