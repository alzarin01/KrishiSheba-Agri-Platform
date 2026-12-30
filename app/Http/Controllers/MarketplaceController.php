<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', 'approved')->with(['farmer', 'category', 'reviews']);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_bn', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'price_low') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_high') {
                $query->orderBy('price', 'desc');
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();
        $districts = Product::where('status', 'approved')->select('district')->distinct()->pluck('district');

        return view('marketplace.index', compact('products', 'categories', 'districts'));
    }

    public function show($id)
    {
        $product = Product::where('status', 'approved')
            ->with(['farmer', 'category', 'reviews.user'])
            ->findOrFail($id);

        $relatedProducts = Product::where('status', 'approved')
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->take(4)
            ->get();

        $canReview = $this->hasReceived($product->id);

        return view('marketplace.show', compact('product', 'relatedProducts', 'canReview'));
    }

    /**
     * Only customers who actually received the crop may review it.
     */
    private function hasReceived(int $productId): bool
    {
        return auth()->check() && OrderItem::where('product_id', $productId)
            ->where('item_status', 'delivered')
            ->whereHas('order', fn ($q) => $q->where('buyer_id', auth()->id()))
            ->exists();
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $product = Product::findOrFail($id);

        if (!$this->hasReceived($product->id)) {
            return back()->with('error', app()->getLocale() === 'bn'
                ? 'ফসলটি কিনে ডেলিভারি পাওয়ার পরই রিভিউ দেওয়া যাবে।'
                : 'You can review a crop only after you have bought and received it.');
        }

        Review::updateOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ], [
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $msg = app()->getLocale() === 'bn' 
            ? 'আপনার মতামত ও রেটিং সফলভাবে জমা হয়েছে!' 
            : 'Thank you! Your review has been submitted.';

        return back()->with('success', $msg);
    }
}
