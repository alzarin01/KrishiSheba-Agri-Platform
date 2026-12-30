<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\OrderItem;
use App\Notifications\PlatformNotification;
use App\Services\Notifier;
use App\Services\PaymentService;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Supply;
use App\Models\AdviceRequest;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_farmers' => User::where('role', 'farmer')->count(),
            'total_buyers' => User::where('role', 'buyer')->count(),
            'total_experts' => User::where('role', 'expert')->count(),
            'pending_crops' => Product::where('status', 'pending')->count(),
            'approved_crops' => Product::where('status', 'approved')->count(),
            'total_orders' => Order::count(),
            'consultation_revenue' => Payment::where('purpose', 'consultation_pass')->where('status', 'verified')->sum('amount'),
            'total_order_revenue' => Order::where('payment_status', 'paid')->sum('grand_total'),
            'total_supplies' => Supply::where('is_active', true)->count(),
            'low_stock_supplies' => Supply::where('is_active', true)->where('stock', '<=', 10)->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'pending_experts' => User::where('role', 'expert')->where('is_verified', false)->count(),
            'open_supply_items' => OrderItem::where('item_type', 'supply')->whereIn('item_status', ['pending', 'confirmed', 'shipped'])->count(),
            'pending_queries' => AdviceRequest::where('status', 'pending')->count(),
        ];

        $pendingCropsList = Product::where('status', 'pending')
            ->with(['farmer', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $recentOrders = Order::with('buyer')->latest()->take(5)->get();
        $recentPayments = Payment::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'pendingCropsList', 'recentOrders', 'recentPayments'));
    }

    public function cropModeration(Request $request)
    {
        $status = $request->get('status', 'pending');
        $crops = Product::where('status', $status)
            ->with(['farmer', 'category'])
            ->latest()
            ->paginate(12);

        $pendingCount = Product::where('status', 'pending')->count();
        $approvedCount = Product::where('status', 'approved')->count();
        $rejectedCount = Product::where('status', 'rejected')->count();

        return view('admin.crops.moderation', compact('crops', 'status', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    public function approveCrop($id)
    {
        $crop = Product::findOrFail($id);
        $crop->status = 'approved';
        $crop->admin_notes = null;
        $crop->save();

        Notifier::send($crop->farmer, new PlatformNotification(
            'ফসল অনুমোদিত হয়েছে', 'Crop approved',
            "'{$crop->name_bn}' এখন বাজারে দেখা যাচ্ছে।",
            "'{$crop->name_en}' is now live in the marketplace.",
            route('marketplace.show', $crop->id, false), 'fa-circle-check', true,
        ));

        $msg = app()->getLocale() === 'bn' 
            ? "ফসল '{$crop->name_bn}' সফলভাবে অনুমোদিত হয়েছে এবং বাজারে প্রদর্শিত হচ্ছে।" 
            : "Crop '{$crop->name_en}' approved and listed in the marketplace.";

        return back()->with('success', $msg);
    }

    public function rejectCrop(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        $crop = Product::findOrFail($id);
        $crop->status = 'rejected';
        $crop->admin_notes = $request->admin_notes;
        $crop->save();

        Notifier::send($crop->farmer, new PlatformNotification(
            'ফসল প্রত্যাখ্যান হয়েছে', 'Crop rejected',
            "'{$crop->name_bn}' অনুমোদন পায়নি। কারণ: {$crop->admin_notes}",
            "'{$crop->name_en}' was not approved. Reason: {$crop->admin_notes}",
            route('farmer.crops.edit', $crop->id, false), 'fa-circle-xmark', true,
        ));

        $msg = app()->getLocale() === 'bn' 
            ? "ফসল '{$crop->name_bn}' প্রত্যাখ্যান করা হয়েছে।" 
            : "Crop '{$crop->name_en}' has been rejected.";

        return back()->with('warning', $msg);
    }

    public function supplies()
    {
        $supplies = Supply::latest()->paginate(10);
        return view('admin.supplies.index', compact('supplies'));
    }

    public function createSupply()
    {
        return view('admin.supplies.create');
    }

    public function storeSupply(Request $request)
    {
        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
            'category' => 'required|string|in:seed,fertilizer,tool,pesticide',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('supplies', 'public');
        }

        Supply::create([
            'name_en' => $validated['name_en'],
            'name_bn' => $validated['name_bn'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'unit' => $validated['unit'],
            'image' => $imagePath,
            'is_active' => true,
        ]);

        $msg = app()->getLocale() === 'bn' ? 'নতুন কৃষি উপকরণ সফলভাবে যোগ করা হয়েছে।' : 'Supply added successfully.';
        return redirect()->route('admin.supplies')->with('success', $msg);
    }

    public function editSupply($id)
    {
        $supply = Supply::findOrFail($id);
        return view('admin.supplies.edit', compact('supply'));
    }

    public function updateSupply(Request $request, $id)
    {
        $supply = Supply::findOrFail($id);

        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'name_bn' => 'required|string|max:255',
            'category' => 'required|string|in:seed,fertilizer,tool,pesticide',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $supply->image = $request->file('image')->store('supplies', 'public');
        }

        $supply->name_en = $validated['name_en'];
        $supply->name_bn = $validated['name_bn'];
        $supply->category = $validated['category'];
        $supply->description = $validated['description'] ?? $supply->description;
        $supply->price = $validated['price'];
        $supply->stock = $validated['stock'];
        $supply->unit = $validated['unit'];
        $supply->is_active = $request->has('is_active');
        $supply->save();

        return redirect()->route('admin.supplies')->with('success', 'Supply updated successfully.');
    }

    public function deleteSupply($id)
    {
        $supply = Supply::findOrFail($id);
        $supply->delete();

        return back()->with('success', 'Supply deleted.');
    }

    public function payments(Request $request)
    {
        $payments = Payment::with(['user', 'order'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $pendingCount = Payment::where('status', 'pending')->count();

        return view('admin.payments.index', compact('payments', 'pendingCount'));
    }

    public function verifyPayment(PaymentService $service, int $id)
    {
        $payment = Payment::where('status', 'pending')->findOrFail($id);
        $service->verify($payment);

        return back()->with('success', __('পেমেন্ট যাচাই করা হয়েছে।'));
    }

    public function rejectPayment(Request $request, PaymentService $service, int $id)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        try {
            $service->reject(Payment::findOrFail($id), $request->reason);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('warning', __('পেমেন্ট প্রত্যাখ্যান করা হয়েছে।'));
    }

    public function orders(Request $request)
    {
        $orders = Order::with(['buyer', 'items.farmer'])
            ->when($request->get('type') === 'supply', fn ($q) => $q->whereHas('items', fn ($i) => $i->where('item_type', 'supply')))
            ->when($request->filled('status'), fn ($q) => $q->where('order_status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Supplies are sold by the platform, so the admin moves them through delivery.
     */
    public function updateSupplyItemStatus(Request $request, int $id)
    {
        $request->validate(['item_status' => 'required|in:confirmed,shipped,delivered']);

        $item = DB::transaction(function () use ($request, $id) {
            $item = OrderItem::where('item_type', 'supply')->lockForUpdate()->findOrFail($id);

            if ($item->item_status === $request->item_status || !$item->canTransitionTo($request->item_status)) {
                return null;
            }

            $item->item_status = $request->item_status;
            $item->save();
            $item->order?->syncOrderStatus();

            return $item;
        });

        if (!$item) {
            return back()->with('error', __('এই স্ট্যাটাসে পরিবর্তন করা যাবে না।'));
        }

        Notifier::itemStatusChanged($item);

        return back()->with('success', __('ডেলিভারি স্ট্যাটাস আপডেট হয়েছে।'));
    }

    public function toggleExpertVerification(int $id)
    {
        $expert = User::where('role', 'expert')->findOrFail($id);
        $expert->update(['is_verified' => !$expert->is_verified]);

        if ($expert->is_verified) {
            Notifier::send($expert, new PlatformNotification(
                'আপনার অ্যাকাউন্ট যাচাই হয়েছে', 'Your account is verified',
                'এখন থেকে আপনি কৃষকদের পরামর্শ দিতে ও নিবন্ধ প্রকাশ করতে পারবেন।',
                'You can now advise farmers and publish articles.',
                route('expert.dashboard', [], false), 'fa-user-check', true,
            ));
        }

        return back()->with('success', __('বিশেষজ্ঞের যাচাই অবস্থা পরিবর্তন করা হয়েছে।'));
    }

    public function users(Request $request)
    {
        $query = User::query();
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }
}
