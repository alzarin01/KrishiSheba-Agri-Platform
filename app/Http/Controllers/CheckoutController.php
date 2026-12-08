<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Supply;
use App\Models\Payment;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function showCheckout()
    {
        $user = auth()->user();
        $cartItems = CartItem::where('user_id', $user->id)
            ->with(['product.farmer', 'supply'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', app()->getLocale() === 'bn' ? 'আপনার কার্ট খালি আছে।' : 'Your cart is empty.');
        }

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item->getSubtotal();
        }

        $deliveryFee = 60.00;
        $grandTotal = $subtotal + $deliveryFee;

        return view('cart.checkout', compact('cartItems', 'subtotal', 'deliveryFee', 'grandTotal', 'user'));
    }

    public function processCheckout(Request $request)
    {
        $validated = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_district' => 'required|string|max:100',
            'payment_method' => 'required|in:cod,bkash,nagad',
            'trx_id' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $cartItems = CartItem::where('user_id', $user->id)
            ->with(['product', 'supply'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty.');
        }

        // Validate payment info if bkash or nagad chosen
        if (in_array($validated['payment_method'], ['bkash', 'nagad'])) {
            if (empty($validated['trx_id'])) {
                // Generate simulated TrxID if using test gateway
                $validated['trx_id'] = strtoupper($validated['payment_method']) . '-' . strtoupper(Str::random(10));
            }
        }

        try {
            $order = DB::transaction(function () use ($validated, $user, $cartItems) {
                $subtotal = 0;

                // Validate and deduct stock atomically
                foreach ($cartItems as $item) {
                    if ($item->item_type === 'crop' && $item->product) {
                        $product = Product::lockForUpdate()->find($item->product_id);
                        if ($item->quantity > $product->stock) {
                            throw new \Exception("Insufficient stock for {$product->name_en}. Only {$product->stock} {$product->unit} available.");
                        }
                        $product->stock -= $item->quantity;
                        $product->save();
                        $subtotal += ($item->quantity * $product->price);
                    } elseif ($item->item_type === 'supply' && $item->supply) {
                        $supply = Supply::lockForUpdate()->find($item->supply_id);
                        if ($item->quantity > $supply->stock) {
                            throw new \Exception("Insufficient stock for supply item {$supply->name_en}.");
                        }
                        $supply->stock -= (int) $item->quantity;
                        $supply->save();
                        $subtotal += ($item->quantity * $supply->price);
                    }
                }

                $deliveryFee = 60.00;
                $grandTotal = $subtotal + $deliveryFee;

                $orderNumber = 'KS-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                $order = Order::create([
                    'buyer_id' => $user->id,
                    'order_number' => $orderNumber,
                    'total_amount' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'grand_total' => $grandTotal,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => in_array($validated['payment_method'], ['bkash', 'nagad']) ? 'paid' : 'unpaid',
                    'trx_id' => $validated['trx_id'] ?? null,
                    'order_status' => 'pending',
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_phone' => $validated['shipping_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_district' => $validated['shipping_district'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                // Create Order Items
                foreach ($cartItems as $item) {
                    if ($item->item_type === 'crop' && $item->product) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'item_type' => 'crop',
                            'product_id' => $item->product_id,
                            'farmer_id' => $item->product->farmer_id,
                            'item_name' => $item->product->name_en,
                            'unit_price' => $item->product->price,
                            'quantity' => $item->quantity,
                            'unit' => $item->product->unit,
                            'subtotal' => $item->quantity * $item->product->price,
                            'item_status' => 'pending',
                        ]);
                    } elseif ($item->item_type === 'supply' && $item->supply) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'item_type' => 'supply',
                            'supply_id' => $item->supply_id,
                            'item_name' => $item->supply->name_en,
                            'unit_price' => $item->supply->price,
                            'quantity' => $item->quantity,
                            'unit' => $item->supply->unit,
                            'subtotal' => $item->quantity * $item->supply->price,
                            'item_status' => 'pending',
                        ]);
                    }
                }

                // If paid online, log payment
                if (in_array($validated['payment_method'], ['bkash', 'nagad'])) {
                    Payment::create([
                        'user_id' => $user->id,
                        'purpose' => 'order_payment',
                        'order_id' => $order->id,
                        'amount' => $grandTotal,
                        'payment_method' => $validated['payment_method'],
                        'trx_id' => $validated['trx_id'],
                        'sender_phone' => $validated['shipping_phone'],
                        'status' => 'verified',
                    ]);
                }

                // Clear buyer's cart
                CartItem::where('user_id', $user->id)->delete();

                return $order;
            });

            $successMsg = app()->getLocale() === 'bn' 
                ? "অর্ডার সফলভাবে সম্পন্ন হয়েছে! আপনার অর্ডার নং: {$order->order_number}" 
                : "Order placed successfully! Your order number is: {$order->order_number}";

            return redirect()->route('order.tracking', $order->id)->with('success', $successMsg);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function trackOrder($id)
    {
        $order = Order::with(['items.product', 'items.supply', 'items.farmer'])
            ->findOrFail($id);

        // Security check: only buyer, farmers selling items in this order, or admin can view
        $user = auth()->user();
        $isAllowed = $user->isAdmin()
            || $order->buyer_id === $user->id
            || ($user->isFarmer() && $order->items->contains('farmer_id', $user->id));

        if (!$isAllowed) {
            abort(403);
        }

        return view('cart.order-tracking', compact('order'));
    }

    public function cancelOrder($id)
    {
        $user = auth()->user();

        try {
            DB::transaction(function () use ($id, $user) {
                $order = Order::with('items')->lockForUpdate()->findOrFail($id);

                if (!$user->isAdmin() && $order->buyer_id !== $user->id) {
                    abort(403);
                }

                if (!$order->canBeCancelled()) {
                    throw new \Exception(app()->getLocale() === 'bn'
                        ? 'অর্ডারটি ইতিমধ্যে নিশ্চিত বা প্রক্রিয়াধীন হওয়ায় বাতিল করা যাবে না।'
                        : 'This order can no longer be cancelled because one or more items are already confirmed or shipped.');
                }

                foreach ($order->items as $item) {
                    if ($item->item_type === 'crop' && $item->product_id) {
                        $product = Product::lockForUpdate()->find($item->product_id);
                        if ($product) {
                            $product->stock += $item->quantity;
                            $product->save();
                        }
                    } elseif ($item->item_type === 'supply' && $item->supply_id) {
                        $supply = Supply::lockForUpdate()->find($item->supply_id);
                        if ($supply) {
                            $supply->stock += (int) $item->quantity;
                            $supply->save();
                        }
                    }
                    $item->item_status = 'cancelled';
                    $item->save();
                }

                $order->order_status = 'cancelled';
                $order->save();
            });

            $msg = app()->getLocale() === 'bn'
                ? 'অর্ডারটি সফলভাবে বাতিল করা হয়েছে এবং স্টক পুনরুদ্ধার করা হয়েছে।'
                : 'Order cancelled successfully and stock has been restored.';

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
