@extends('layouts.app')

@section('title', __('Cart') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-3xl font-black text-slate-900 font-bangla">{{ __('Cart') }}</h1>
            <p class="text-xs text-slate-500 font-bangla">{{ app()->getLocale() === 'bn' ? 'আপনার নির্বাচিত ফসল ও কৃষি উপকরণ' : 'Your selected fresh crops and farming inputs' }}</p>
        </div>
        @if($cartItems->count() > 0)
            <form method="POST" action="{{ route('cart.clear') }}">
                @csrf
                <button type="submit" class="text-xs text-red-600 hover:underline font-bold flex items-center gap-1 font-bangla">
                    <i class="fa-solid fa-trash-can"></i> {{ app()->getLocale() === 'bn' ? 'কার্ট খালি করুন' : 'Clear All' }}
                </button>
            </form>
        @endif
    </div>

    @if($cartItems->isEmpty())
        <div class="text-center py-20 bg-white rounded-3xl border border-slate-200 shadow-sm max-w-xl mx-auto">
            <div class="w-20 h-20 rounded-full bg-brand-50 text-brand-600 mx-auto flex items-center justify-center text-3xl mb-4">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 font-bangla">{{ app()->getLocale() === 'bn' ? 'আপনার শপিং কার্ট খালি আছে' : 'Your Shopping Cart is Empty' }}</h3>
            <p class="text-xs text-slate-500 mt-1 mb-6 font-bangla">{{ app()->getLocale() === 'bn' ? 'তাজা দেশি ফসল বা কৃষি উপকরণ কিনতে বাজার দেখুন।' : 'Explore our verified farmer harvest catalog.' }}</p>
            <a href="{{ route('marketplace.index') }}" class="px-6 py-3 rounded-xl text-white font-bold text-xs gradient-green shadow-md shadow-brand-500/20">
                {{ __('Marketplace') }} &rarr;
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Items Table -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="divide-y divide-slate-100">
                    @foreach($cartItems as $item)
                        @php
                            $isCrop = $item->item_type === 'crop' && $item->product;
                            $isSupply = $item->item_type === 'supply' && $item->supply;
                            $name = $isCrop ? (app()->getLocale() === 'bn' ? $item->product->name_bn : $item->product->name_en) : ($isSupply ? (app()->getLocale() === 'bn' ? $item->supply->name_bn : $item->supply->name_en) : __('Unavailable Item'));
                            $price = $isCrop ? $item->product->price : ($isSupply ? $item->supply->price : 0);
                            $unit = $isCrop ? $item->product->unit : ($isSupply ? $item->supply->unit : '');
                            $imageUrl = $isCrop ? $item->product->image_url : ($isSupply ? $item->supply->image_url : null);
                        @endphp
                        <div class="p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                    @if($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full gradient-green flex items-center justify-center text-white">
                                            <i class="fa-solid fa-seedling"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-2 py-0.5 rounded">
                                        {{ $item->item_type }}
                                    </span>
                                    <h4 class="text-sm font-bold text-slate-900 mt-1 font-bangla">{{ $name }}</h4>
                                    <p class="text-xs text-slate-400">৳{{ number_format($price, 2) }} / {{ $unit }}</p>
                                </div>
                            </div>

                            <!-- Quantity & Subtotal -->
                            <div class="flex items-center gap-6 w-full sm:w-auto justify-between sm:justify-end">
                                <form method="POST" action="{{ route('cart.update', $item->id) }}" class="flex items-center">
                                    @csrf
                                    <div class="flex items-center rounded-xl border border-slate-200 overflow-hidden bg-slate-50">
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="0.5" step="0.5"
                                               class="w-16 text-center py-1.5 text-xs font-bold bg-white focus:outline-none">
                                        <button type="submit" class="px-2 py-1.5 text-xs text-brand-700 hover:bg-brand-50 font-bold">
                                            <i class="fa-solid fa-arrows-rotate"></i>
                                        </button>
                                    </div>
                                </form>

                                <div class="text-right min-w-[80px]">
                                    <span class="text-sm font-black text-brand-800">৳{{ number_format($item->getSubtotal(), 2) }}</span>
                                </div>

                                <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                    @csrf
                                    <button type="submit" class="text-slate-400 hover:text-red-600 transition p-1">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary Card -->
            <div class="lg:col-span-4">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4 sticky top-28">
                    <h3 class="text-base font-bold text-slate-900 pb-3 border-b border-slate-100 font-bangla">
                        {{ __('Order Summary') }}
                    </h3>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="font-bold text-slate-900">৳{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>{{ __('Delivery Fee') }} (সারা বাংলাদেশ)</span>
                            <span class="font-bold text-slate-900">৳{{ number_format($deliveryFee, 2) }}</span>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex justify-between text-sm">
                            <span class="font-black text-slate-900 font-bangla">{{ __('Payable Amount') }}</span>
                            <span class="font-black text-brand-700 text-lg">৳{{ number_format($grandTotal, 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="w-full text-center block py-3.5 rounded-2xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/25 hover:shadow-xl transition transform active:scale-[0.99] font-bangla">
                        {{ __('Checkout') }} &rarr;
                    </a>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500 space-y-1">
                        <p><i class="fa-solid fa-shield-halved text-brand-600 mr-1"></i> সরাসরি কৃষক সুরক্ষা নিশ্চিত</p>
                        <p><i class="fa-solid fa-truck text-brand-600 mr-1"></i> ক্যাশ অন ডেলিভারি ও বিকাশ/নগদ প্রযোজ্য</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
