<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class BuyerDashboardController extends Controller
{
    public function index()
    {
        $buyer = auth()->user();

        $orders = Order::where('buyer_id', $buyer->id)
            ->with(['items.product.category', 'items.supply'])
            ->latest()
            ->take(5)
            ->get();

        $totalSpent = Order::where('buyer_id', $buyer->id)
            ->where('order_status', '!=', 'cancelled')
            ->sum('grand_total');

        $totalOrders = Order::where('buyer_id', $buyer->id)->count();
        $pendingOrders = Order::where('buyer_id', $buyer->id)
            ->whereNotIn('order_status', ['delivered', 'cancelled'])
            ->count();

        return view('buyer.dashboard', compact('buyer', 'orders', 'totalSpent', 'totalOrders', 'pendingOrders'));
    }

    public function orders()
    {
        $buyer = auth()->user();
        $orders = Order::where('buyer_id', $buyer->id)
            ->with(['items.product.category', 'items.supply'])
            ->latest()
            ->paginate(10);

        return view('buyer.orders', compact('orders'));
    }
}
