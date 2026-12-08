<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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

    public function payments()
    {
        $payments = Payment::with('user')->latest()->paginate(15);
        return view('admin.payments.index', compact('payments'));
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
