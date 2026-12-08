@extends('layouts.app')

@section('title', __('Marketplace') . ' - KrishiSheba')

@section('content')
<div class="py-8 bg-brand-50/50 border-b border-brand-100 mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 font-bangla">{{ __('Marketplace') }}</h1>
                <p class="text-xs sm:text-sm text-slate-600 font-bangla">
                    {{ app()->getLocale() === 'bn' ? 'সরাসরি কৃষকের খামার থেকে তাজা ফসল কিনুন • কোনো দালাল বা মধ্যস্বত্বভোগী নেই' : 'Direct farm-to-table crop marketplace • Zero middleman price markup' }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1.5 rounded-full bg-white border border-brand-200 text-brand-800 text-xs font-bold font-bangla shadow-sm">
                    <i class="fa-solid fa-leaf text-brand-600 mr-1"></i> {{ $products->total() }} {{ app()->getLocale() === 'bn' ? 'টি ফসল তালিকাভুক্ত' : 'approved crops listed' }}
                </span>
            </div>
        </div>

        <!-- Search & Filter Controls -->
        <form method="GET" action="{{ route('marketplace.index') }}" class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search -->
            <div class="lg:col-span-2">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="{{ __('Search crops, vegetables, seeds...') }}"
                           class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
            </div>

            <!-- Category -->
            <div>
                <select name="category" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'bn' ? $cat->name_bn : $cat->name_en }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- District -->
            <div>
                <select name="district" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <option value="">{{ __('All Districts') }}</option>
                    @foreach($districts as $d)
                        <option value="{{ $d }}" {{ request('district') == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sort & Submit -->
            <div class="flex gap-2">
                <select name="sort" class="w-full px-2.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    <option value="latest">{{ __('Latest') }}</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm hover:shadow transition">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition group flex flex-col justify-between">
                <div>
                    <!-- Image -->
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name_en }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full gradient-green flex items-center justify-center text-white">
                                <i class="fa-solid fa-wheat-awn text-5xl"></i>
                            </div>
                        @endif

                        <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1">
                            <i class="fa-solid fa-location-dot text-brand-400"></i> {{ $product->district }}
                        </span>

                        <span class="absolute top-3 right-3 bg-brand-500 text-white text-[11px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                            <i class="fa-solid fa-check text-[10px]"></i> {{ __('Approved') }}
                        </span>
                    </div>

                    <!-- Details -->
                    <div class="p-5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-2 py-0.5 rounded font-bangla">
                            {{ $product->category ? (app()->getLocale() === 'bn' ? $product->category->name_bn : $product->category->name_en) : __('General') }}
                        </span>

                        <h3 class="text-base font-bold text-slate-900 mt-2 line-clamp-1 group-hover:text-brand-700 transition font-bangla">
                            <a href="{{ route('marketplace.show', $product->id) }}">
                                {{ app()->getLocale() === 'bn' ? $product->name_bn : $product->name_en }}
                            </a>
                        </h3>

                        <div class="flex items-center gap-1.5 mt-1.5 text-xs text-slate-500">
                            <i class="fa-solid fa-user-circle text-slate-400"></i>
                            <span class="font-medium truncate">{{ $product->farmer->name }}</span>
                        </div>

                        <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
                            <span>{{ __('Stock') }}: <strong class="text-slate-800">{{ $product->stock }} {{ $product->unit }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-0 border-t border-slate-100 flex items-center justify-between mt-2">
                    <div>
                        <span class="text-[11px] text-slate-400 block">{{ __('Price') }}</span>
                        <span class="text-xl font-black text-brand-700">৳{{ number_format($product->price, 0) }}</span>
                        <span class="text-xs text-slate-500">/ {{ $product->unit }}</span>
                    </div>

                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="item_type" value="crop">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="p-2.5 rounded-xl bg-brand-50 text-brand-700 hover:bg-brand-600 hover:text-white transition shadow-sm font-bold text-xs flex items-center gap-1.5">
                            <i class="fa-solid fa-cart-plus text-sm"></i>
                            <span>{{ __('Add to Cart') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-3xl border border-slate-200">
                <i class="fa-solid fa-basket-shopping text-5xl text-slate-300 mb-3"></i>
                <p class="text-slate-600 font-bold font-bangla">কোনো ফসল পাওয়া যায়নি। ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন।</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $products->links() }}
    </div>
</div>
@endsection
