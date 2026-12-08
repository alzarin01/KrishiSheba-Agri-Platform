<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Supply;

class CartController extends Controller
{
    private function getCartQuery()
    {
        if (auth()->check()) {
            return CartItem::where('user_id', auth()->id());
        }
        $sessionId = session()->getId();
        return CartItem::where('session_id', $sessionId);
    }

    public function index()
    {
        $cartItems = $this->getCartQuery()->with(['product.farmer', 'supply'])->get();

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item->getSubtotal();
        }

        $deliveryFee = $cartItems->count() > 0 ? 60.00 : 0.00;
        $grandTotal = $subtotal + $deliveryFee;

        return view('cart.index', compact('cartItems', 'subtotal', 'deliveryFee', 'grandTotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'item_type' => 'required|in:crop,supply',
            'product_id' => 'nullable|exists:products,id',
            'supply_id' => 'nullable|exists:supplies,id',
            'quantity' => 'required|numeric|min:0.5',
        ]);

        $itemType = $request->item_type;
        $productId = $request->product_id;
        $supplyId = $request->supply_id;
        $qty = (float) $request->quantity;

        // Check stock availability
        if ($itemType === 'crop') {
            $product = Product::findOrFail($productId);
            if ($qty > $product->stock) {
                return back()->with('error', app()->getLocale() === 'bn' 
                    ? "দুঃখিত, পর্যাপ্ত মজুদ নেই। সর্বোচ্চ মজুদ: {$product->stock} {$product->unit}" 
                    : "Sorry, insufficient stock available. Maximum: {$product->stock} {$product->unit}");
            }
        } elseif ($itemType === 'supply') {
            $supply = Supply::findOrFail($supplyId);
            if ($qty > $supply->stock) {
                return back()->with('error', app()->getLocale() === 'bn' 
                    ? "দুঃখিত, পর্যাপ্ত সরঞ্জাম মজুদ নেই। সর্বোচ্চ মজুদ: {$supply->stock} {$supply->unit}" 
                    : "Sorry, insufficient supply stock. Maximum: {$supply->stock} {$supply->unit}");
            }
        }

        $userId = auth()->id();
        $sessionId = session()->getId();

        $query = CartItem::query();
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }

        if ($itemType === 'crop') {
            $query->where('product_id', $productId);
        } else {
            $query->where('supply_id', $supplyId);
        }

        $cartItem = $query->first();

        if ($cartItem) {
            $cartItem->quantity += $qty;
            $cartItem->save();
        } else {
            CartItem::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'item_type' => $itemType,
                'product_id' => $productId,
                'supply_id' => $supplyId,
                'quantity' => $qty,
            ]);
        }

        $msg = app()->getLocale() === 'bn' 
            ? 'পণ্যটি সফলভাবে কার্টে যোগ করা হয়েছে!' 
            : 'Item added to your shopping cart!';

        if ($request->has('buy_now')) {
            return redirect()->route('cart.index');
        }

        return back()->with('success', $msg);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|numeric|min:0.5',
        ]);

        $cartItem = $this->getCartQuery()->findOrFail($id);
        $qty = (float) $request->quantity;

        if ($cartItem->item_type === 'crop' && $cartItem->product) {
            if ($qty > $cartItem->product->stock) {
                return back()->with('error', "Stock limit exceeded ({$cartItem->product->stock} available).");
            }
        }

        $cartItem->quantity = $qty;
        $cartItem->save();

        return back()->with('success', 'Cart updated successfully.');
    }

    public function remove($id)
    {
        $cartItem = $this->getCartQuery()->findOrFail($id);
        $cartItem->delete();

        $msg = app()->getLocale() === 'bn' ? 'পণ্যটি কার্ট থেকে সরানো হয়েছে।' : 'Item removed from cart.';
        return back()->with('success', $msg);
    }

    public function clear()
    {
        $this->getCartQuery()->delete();
        $msg = app()->getLocale() === 'bn' ? 'কার্ট খালি করা হয়েছে।' : 'Cart cleared.';
        return back()->with('info', $msg);
    }
}
