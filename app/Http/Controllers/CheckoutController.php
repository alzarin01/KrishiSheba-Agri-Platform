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
use App\Services\Notifier;
use App\Services\PaymentService;
use App\Services\SslCommerz;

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

        $gatewayEnabled = app(SslCommerz::class)->enabled();

        return view('cart.checkout', compact('cartItems', 'subtotal', 'deliveryFee', 'grandTotal', 'user', 'gatewayEnabled'));
    }

    public function processCheckout(Request $request)
    {
        $gatewayEnabled = app(SslCommerz::class)->enabled();
        $isManual = in_array($request->input('payment_method'), ['bkash', 'nagad'], true);

        $validated = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_district' => 'required|string|max:100',
            'payment_method' => 'required|in:cod,bkash,nagad' . ($gatewayEnabled ? ',online' : ''),
            'trx_id' => $isManual ? ['required', ...PaymentService::trxRules()] : ['nullable'],
            'notes' => 'nullable|string|max:500',
        ], PaymentService::trxMessages());

        $user = auth()->user();
        $trxId = $isManual ? strtoupper($validated['trx_id']) : null;

        try {
            $order = DB::transaction(function () use ($validated, $user, $isManual, $trxId) {
                $cartItems = CartItem::where('user_id', $user->id)->lockForUpdate()->get();

                if ($cartItems->isEmpty()) {
                    throw new \DomainException($this->t('আপনার কার্ট খালি আছে।', 'Your cart is empty.'));
                }

                $lines = $cartItems->map(fn (CartItem $item) => $this->reserveStock($item));
                $subtotal = $lines->sum('subtotal');
                $deliveryFee = 60.00;

                $order = Order::create([
                    'buyer_id' => $user->id,
                    'order_number' => 'KS-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                    'total_amount' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'grand_total' => $subtotal + $deliveryFee,
                    'payment_method' => $validated['payment_method'],
                    // A typed TrxID proves nothing by itself: an admin verifies it.
                    'payment_status' => $isManual ? 'pending' : 'unpaid',
                    'trx_id' => $trxId,
                    'order_status' => 'pending',
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_phone' => $validated['shipping_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_district' => $validated['shipping_district'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                $order->items()->createMany($lines->all());

                if ($isManual) {
                    Payment::create([
                        'user_id' => $user->id,
                        'purpose' => 'order_payment',
                        'order_id' => $order->id,
                        'amount' => $order->grand_total,
                        'payment_method' => $validated['payment_method'],
                        'trx_id' => $trxId,
                        'sender_phone' => $validated['shipping_phone'],
                        'status' => 'pending',
                    ]);
                }

                CartItem::where('user_id', $user->id)->delete();

                return $order;
            });
        } catch (\DomainException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        Notifier::orderPlaced($order);

        if ($validated['payment_method'] === 'online') {
            return app(PaymentController::class)->payOrder($order->id);
        }

        return redirect()->route('order.tracking', $order->id)->with('success', $this->t(
            "অর্ডার সফলভাবে সম্পন্ন হয়েছে! আপনার অর্ডার নং: {$order->order_number}",
            "Order placed successfully! Your order number is: {$order->order_number}"
        ));
    }

    /**
     * Take the stock for one cart line and return its order line.
     * The conditional UPDATE keeps stock from going negative when two buyers order at once.
     */
    private function reserveStock(CartItem $item): array
    {
        $isCrop = $item->item_type === 'crop';
        $source = $isCrop
            ? Product::where('status', 'approved')->find($item->product_id)
            : Supply::where('is_active', true)->find($item->supply_id);

        if (!$source) {
            throw new \DomainException($this->t(
                'কার্টের একটি পণ্য এখন আর বিক্রির জন্য নেই। সেটি সরিয়ে আবার চেষ্টা করুন।',
                'An item in your cart is no longer for sale. Remove it and try again.'
            ));
        }

        $quantity = (float) $item->quantity;
        $taken = $source->newQuery()->whereKey($source->id)->where('stock', '>=', $quantity)->decrement('stock', $quantity);

        if (!$taken) {
            throw new \DomainException($this->t(
                "'{$source->name_bn}' এর পর্যাপ্ত মজুদ নেই। মজুদ আছে: {$source->stock} {$source->unit}।",
                "Not enough stock for '{$source->name_en}'. Available: {$source->stock} {$source->unit}."
            ));
        }

        return [
            'item_type' => $item->item_type,
            'product_id' => $isCrop ? $source->id : null,
            'supply_id' => $isCrop ? null : $source->id,
            'farmer_id' => $isCrop ? $source->farmer_id : null,
            'item_name' => $source->name_en,
            'unit_price' => $source->price,
            'quantity' => $quantity,
            'unit' => $source->unit,
            'subtotal' => round($quantity * (float) $source->price, 2),
            'item_status' => 'pending',
        ];
    }

    private function t(string $bn, string $en): string
    {
        return app()->getLocale() === 'bn' ? $bn : $en;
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

        $gatewayEnabled = app(SslCommerz::class)->enabled();

        return view('cart.order-tracking', compact('order', 'gatewayEnabled'));
    }

    public function cancelOrder($id)
    {
        $user = auth()->user();

        try {
            $order = DB::transaction(function () use ($id, $user) {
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
                if ($order->payment_status === 'paid') {
                    $order->payment_status = 'refund_due';
                }
                $order->save();

                return $order;
            });

            Notifier::orderCancelled($order);

            $msg = app()->getLocale() === 'bn'
                ? 'অর্ডারটি সফলভাবে বাতিল করা হয়েছে এবং স্টক পুনরুদ্ধার করা হয়েছে।'
                : 'Order cancelled successfully and stock has been restored.';

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
