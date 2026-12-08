@extends('layouts.app')

@section('title', (app()->getLocale() === 'bn' ? $product->name_bn : $product->name_en) . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6 font-bangla">
        <a href="{{ route('home') }}" class="hover:text-brand-700">{{ __('Home') }}</a>
        <span>/</span>
        <a href="{{ route('marketplace.index') }}" class="hover:text-brand-700">{{ __('Marketplace') }}</a>
        <span>/</span>
        <span class="text-slate-800 font-bold truncate">{{ app()->getLocale() === 'bn' ? $product->name_bn : $product->name_en }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Left: Image Gallery -->
        <div class="lg:col-span-6">
            <div class="bg-white rounded-3xl p-4 border border-slate-200/80 shadow-sm overflow-hidden sticky top-28">
                <div class="relative h-96 sm:h-[420px] rounded-2xl overflow-hidden bg-slate-100">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name_en }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full gradient-green flex items-center justify-center text-white">
                            <i class="fa-solid fa-wheat-awn text-7xl"></i>
                        </div>
                    @endif

                    <span class="absolute top-4 left-4 bg-black/60 backdrop-blur-md text-white text-xs font-semibold px-3 py-1.5 rounded-full flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-brand-400"></i> {{ $product->district }}
                    </span>

                    <span class="absolute top-4 right-4 bg-brand-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">
                        <i class="fa-solid fa-check-circle mr-1"></i> {{ __('Approved') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Right: Crop Details & Purchase Form -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full font-bangla">
                        {{ $product->category ? (app()->getLocale() === 'bn' ? $product->category->name_bn : $product->category->name_en) : __('General') }}
                    </span>
                    <div class="flex items-center gap-1 text-amber-500 text-xs font-bold">
                        <i class="fa-solid fa-star"></i>
                        <span>{{ number_format($product->averageRating(), 1) }}</span>
                        <span class="text-slate-400">({{ $product->reviews->count() }} {{ __('Reviews') }})</span>
                    </div>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-bangla leading-tight">
                    {{ app()->getLocale() === 'bn' ? $product->name_bn : $product->name_en }}
                </h1>
                <p class="text-xs text-slate-400">English Title: {{ $product->name_en }}</p>

                <!-- Pricing Block -->
                <div class="p-4 rounded-2xl bg-brand-50/70 border border-brand-200/80 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-500 block font-bangla">{{ __('Price') }} (সরাসরি কৃষকের দর)</span>
                        <div class="flex items-baseline gap-1 mt-0.5">
                            <span class="text-3xl font-black text-brand-800">৳{{ number_format($product->price, 2) }}</span>
                            <span class="text-sm font-semibold text-slate-600">/ {{ $product->unit }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-500 block font-bangla">{{ __('Stock') }}</span>
                        <span class="text-base font-bold text-slate-800">{{ $product->stock }} {{ $product->unit }}</span>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 font-bangla">{{ __('Description') }}</h4>
                    <p class="text-sm text-slate-600 leading-relaxed font-bangla">
                        {{ $product->description }}
                    </p>
                </div>

                <!-- Harvest Details -->
                <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl bg-slate-50 text-xs text-slate-600 font-bangla">
                    <div>
                        <span class="text-slate-400 block">ফসল তোলার তারিখ:</span>
                        <strong class="text-slate-800">{{ $product->harvest_date ? $product->harvest_date->format('d M, Y') : 'সম্প্রতি সংগৃহীত' }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block">উৎপাদন এলাকা:</span>
                        <strong class="text-slate-800">{{ $product->location ?? $product->district }}</strong>
                    </div>
                </div>

                <!-- Add to Cart Form -->
                <form method="POST" action="{{ route('cart.add') }}" class="pt-4 border-t border-slate-100 space-y-4">
                    @csrf
                    <input type="hidden" name="item_type" value="crop">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="flex items-center gap-3">
                        <label class="text-xs font-bold text-slate-700 uppercase font-bangla">পরিমাণ ({{ $product->unit }}):</label>
                        <div class="flex items-center rounded-xl border border-slate-300 w-36 overflow-hidden">
                            <input type="number" name="quantity" value="1" min="0.5" max="{{ $product->stock }}" step="0.5" required
                                   class="w-full text-center py-2 text-sm font-bold text-slate-800 focus:outline-none">
                            <span class="pr-3 text-xs text-slate-400 font-semibold">{{ $product->unit }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 py-3.5 rounded-2xl bg-brand-50 hover:bg-brand-100 text-brand-800 font-bold text-sm border border-brand-300 transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-cart-plus"></i>
                            <span>{{ __('Add to Cart') }}</span>
                        </button>
                        <button type="submit" name="buy_now" value="1" class="flex-1 py-3.5 rounded-2xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/30 hover:shadow-xl transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-bolt"></i>
                            <span>{{ __('Buy Now') }}</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Farmer Seller Card -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-brand-100 text-brand-800 flex items-center justify-center font-bold text-xl shadow-inner">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-brand-700 uppercase tracking-wider bg-brand-50 px-2 py-0.5 rounded">কৃষক বিক্রেতা</span>
                        <h4 class="text-base font-bold text-slate-900 mt-1 font-bangla">{{ $product->farmer->name }}</h4>
                        <p class="text-xs text-slate-500 font-bangla"><i class="fa-solid fa-location-dot text-slate-400 mr-1"></i> {{ $product->farmer->district }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center gap-1">
                        <i class="fa-solid fa-shield-check"></i> {{ __('Verified') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-14 bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm">
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-xl font-black text-slate-900 font-bangla">{{ __('Customer Reviews') }}</h3>
                <p class="text-xs text-slate-500 font-bangla">{{ app()->getLocale() === 'bn' ? 'সরাসরি ক্রেতাদের অভিজ্ঞতা ও রেটিং' : 'Real buyer ratings and feedback' }}</p>
            </div>
            <div class="text-right">
                <span class="text-2xl font-black text-amber-500">★ {{ number_format($product->averageRating(), 1) }}</span>
                <span class="text-xs text-slate-400 block font-bangla">{{ $product->reviews->count() }} টি রিভিউ</span>
            </div>
        </div>

        <div class="space-y-4">
            @forelse($product->reviews as $rev)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                    <div class="flex items-center justify-between">
                        <strong class="text-xs text-slate-900">{{ $rev->user->name }}</strong>
                        <div class="text-amber-400 text-xs">
                            @for($i=1; $i<=5; $i++)
                                <i class="{{ $i <= $rev->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed font-bangla">{{ $rev->comment }}</p>
                    <span class="text-[10px] text-slate-400 block">{{ $rev->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 italic font-bangla">এখনো কোনো রিভিউ দেওয়া হয়নি। প্রথম রিভিউ দিন!</p>
            @endforelse
        </div>

        <!-- Write a Review Form -->
        @auth
            <form method="POST" action="{{ route('marketplace.review', $product->id) }}" class="mt-8 pt-6 border-t border-slate-100 space-y-3">
                @csrf
                <h4 class="text-sm font-bold text-slate-800 font-bangla">{{ __('Write a Review') }}</h4>
                <div class="flex items-center gap-4">
                    <label class="text-xs font-bold text-slate-600">{{ __('Rating') }}:</label>
                    <select name="rating" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-amber-600">
                        <option value="5">★★★★★ (5 Star - Excellent)</option>
                        <option value="4">★★★★☆ (4 Star - Very Good)</option>
                        <option value="3">★★★☆☆ (3 Star - Average)</option>
                        <option value="2">★★☆☆☆ (2 Star - Poor)</option>
                        <option value="1">★☆☆☆☆ (1 Star - Bad)</option>
                    </select>
                </div>
                <textarea name="comment" rows="3" placeholder="ফসলের সতেজতা, মান ও কৃষকের ব্যবহার সম্পর্কে মতামত লিখুন..." required
                          class="w-full p-3 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500"></textarea>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-white font-bold text-xs gradient-green shadow-sm font-bangla">
                    {{ __('Write a Review') }}
                </button>
            </form>
        @else
            <div class="mt-6 p-4 rounded-2xl bg-brand-50/50 border border-brand-200 text-center text-xs font-bangla">
                রিভিউ দিতে দয়া করে <a href="{{ route('login') }}" class="font-bold text-brand-700 underline">লগইন করুন</a>।
            </div>
        @endauth
    </div>
</div>
@endsection
