<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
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

    /**
     * Load the item being bought, or fail with a message the customer can act on.
     */
    private function sellable(string $type, mixed $id): Product|Supply
    {
        $source = $type === 'crop'
            ? Product::where('status', 'approved')->find($id)
            : Supply::where('is_active', true)->find($id);

        if (!$source) {
            throw ValidationException::withMessages(['quantity' => $this->t('এই পণ্যটি এখন বিক্রির জন্য নেই।', 'This item is not for sale right now.')]);
        }

        if ($source instanceof Product && $source->farmer_id === auth()->id()) {
            throw ValidationException::withMessages(['quantity' => $this->t('নিজের ফসল নিজে কেনা যাবে না।', 'You cannot buy your own crop.')]);
        }

        return $source;
    }

    private function checkQuantity(Product|Supply $source, float $quantity): void
    {
        // Seeds, fertilizer bags and tools are sold in whole units.
        if ($source instanceof Supply && floor($quantity) !== $quantity) {
            throw ValidationException::withMessages(['quantity' => $this->t('উপকরণের পরিমাণ পূর্ণ সংখ্যা হতে হবে।', 'Supplies are sold in whole units.')]);
        }

        if ($quantity > (float) $source->stock) {
            throw ValidationException::withMessages(['quantity' => $this->t(
                "পর্যাপ্ত মজুদ নেই। সর্বোচ্চ: {$source->stock} {$source->unit}",
                "Not enough stock. Maximum: {$source->stock} {$source->unit}"
            )]);
        }
    }

    public function add(Request $request)
    {
        $request->validate([
            'item_type' => 'required|in:crop,supply',
            'product_id' => 'required_if:item_type,crop|nullable|integer',
            'supply_id' => 'required_if:item_type,supply|nullable|integer',
            'quantity' => 'required|numeric|min:0.5|max:1000000',
        ]);

        $type = $request->item_type;
        $column = $type === 'crop' ? 'product_id' : 'supply_id';
        $source = $this->sellable($type, $request->input($column));

        $cartItem = $this->getCartQuery()->where($column, $source->id)->first();
        $quantity = (float) $request->quantity + (float) ($cartItem->quantity ?? 0);
        $this->checkQuantity($source, $quantity);

        if ($cartItem) {
            $cartItem->update(['quantity' => $quantity]);
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'session_id' => session()->getId(),
                'item_type' => $type,
                $column => $source->id,
                'quantity' => $quantity,
            ]);
        }

        if ($request->has('buy_now')) {
            return redirect()->route('cart.index');
        }

        return back()->with('success', $this->t('পণ্যটি সফলভাবে কার্টে যোগ করা হয়েছে!', 'Item added to your shopping cart!'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|numeric|min:0.5|max:1000000',
        ]);

        $cartItem = $this->getCartQuery()->findOrFail($id);
        $quantity = (float) $request->quantity;

        $this->checkQuantity($this->sellable($cartItem->item_type, $cartItem->product_id ?? $cartItem->supply_id), $quantity);
        $cartItem->update(['quantity' => $quantity]);

        return back()->with('success', $this->t('কার্ট আপডেট হয়েছে।', 'Cart updated.'));
    }

    private function t(string $bn, string $en): string
    {
        return app()->getLocale() === 'bn' ? $bn : $en;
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
