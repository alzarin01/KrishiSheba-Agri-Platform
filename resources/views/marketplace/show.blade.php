@extends('layouts.app')

@section('title', (app()->getLocale() === 'bn' ? $product->name_bn : $product->name_en) . ' - KrishiSheba')

@section('content')
@php
    $bn = app()->getLocale() === 'bn';
    $name = $bn ? $product->name_bn : $product->name_en;
    $category = $product->category ? ($bn ? $product->category->name_bn : $product->category->name_en) : __('General');
    $place = fn ($d) => $bn ? config("districts.{$d}.bn", $d) : $d;
    $reviews = $product->reviews;
    $stars = fn ($n) => str_repeat('★', $n) . str_repeat('☆', 5 - $n);
@endphp
<div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 font-bangla" data-crop-page>
    <nav class="flex items-center gap-2 text-sm text-slate-700 mb-5">
        <a href="{{ route('home') }}" class="hover:underline">{{ __('Home') }}</a><i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('marketplace.index') }}" class="hover:underline">{{ __('Marketplace') }}</a><i class="fa-solid fa-chevron-right text-[10px]"></i>
        <strong class="truncate text-slate-900">{{ $name }}</strong>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Photo -->
        <div class="lg:col-span-7 lg:sticky lg:top-28 glass rounded-[2rem] p-3">
            <div class="crop-photo !m-0 !h-80 sm:!h-[34rem] !rounded-[1.5rem]">
                <img src="{{ $product->photo_url }}" alt="{{ $name }}" style="view-transition-name: crop-photo">
                <div class="absolute z-10 inset-x-6 bottom-6 text-white">
                    <p class="font-semibold"><i class="fa-solid fa-location-dot text-[#f7c325] mr-1"></i> {{ $place($product->district) }}</p>
                    <p class="text-sm text-brand-100 mt-1"><i class="fa-solid fa-circle-check mr-1"></i> {{ __('Approved') }}@unless($product->image_url) • {{ __('প্রতীকী ছবি') }}@endunless</p>
                </div>
            </div>
        </div>

        <!-- Details and purchase -->
        <div class="lg:col-span-5 space-y-6">
            <section class="glass rounded-[2rem] p-6 sm:p-8">
                <div class="flex items-center justify-between gap-4 text-sm font-semibold">
                    <span class="text-brand-800">{{ $category }}</span>
                    <span class="text-slate-700"><i class="fa-solid fa-star text-amber-500"></i> {{ $reviews->count() ? number_format($product->averageRating(), 1) : __('নতুন') }} ({{ $reviews->count() }} {{ __('Reviews') }})</span>
                </div>
                <h1 class="mt-2 text-3xl sm:text-4xl font-bold leading-tight text-slate-900">{{ $name }}</h1>
                @if($bn)<p class="mt-1 text-sm text-slate-600">{{ $product->name_en }}</p>@endif

                <div class="mt-6 flex items-end justify-between gap-4 rounded-2xl p-5 bg-[linear-gradient(135deg,#ffe9a8,#f6c738)] text-[#3a2407]">
                    <div>
                        <span class="text-sm font-medium">{{ __('Price') }} ({{ __('সরাসরি কৃষকের দর') }})</span>
                        <p><strong class="text-4xl font-extrabold">৳{{ number_format($product->price, 2) }}</strong> <span class="font-semibold">/ {{ __($product->unit) }}</span></p>
                    </div>
                    <p class="text-right"><span class="block text-sm">{{ __('Stock') }}</span><strong class="text-lg">{{ $product->stock + 0 }} {{ __($product->unit) }}</strong></p>
                </div>

                <h2 class="mt-6 font-bold text-slate-900">{{ __('Description') }}</h2>
                <p class="mt-1.5 text-slate-700 leading-relaxed">{{ $product->description }}</p>

                <dl class="mt-5 grid grid-cols-2 gap-4 border-y-2 border-dashed border-brand-700/25 py-4">
                    <div><dt class="text-sm text-slate-600"><i class="fa-regular fa-calendar mr-1"></i> {{ __('ফসল তোলার তারিখ') }}</dt><dd class="font-bold text-slate-900">{{ $product->harvest_date ? $product->harvest_date->format('d M, Y') : __('সম্প্রতি সংগৃহীত') }}</dd></div>
                    <div><dt class="text-sm text-slate-600"><i class="fa-solid fa-tractor mr-1"></i> {{ __('উৎপাদন এলাকা') }}</dt><dd class="font-bold text-slate-900">{{ $product->location ?? $place($product->district) }}</dd></div>
                </dl>

                <form method="POST" action="{{ route('cart.add') }}" data-cart-form class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="item_type" value="crop">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex items-center gap-3">
                        <label for="qty" class="font-bold text-slate-900">{{ __('পরিমাণ') }}</label>
                        <input id="qty" type="number" name="quantity" value="1" min="0.5" max="{{ $product->stock + 0 }}" step="0.5" required class="w-28 text-center rounded-xl border font-bold">
                        <span class="text-slate-700">{{ __($product->unit) }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="gradient-green flex-1 py-4 rounded-2xl text-white font-bold"><i class="fa-solid fa-basket-shopping mr-1.5"></i> {{ __('Add to Cart') }}</button>
                        <button type="submit" name="buy_now" value="1" class="btn-mustard flex-1 py-4 rounded-2xl font-bold"><i class="fa-solid fa-bag-shopping mr-1.5"></i> {{ __('Buy Now') }}</button>
                    </div>
                </form>
            </section>

            <!-- Farmer -->
            @php $farmerRating = $product->farmer->rating(); @endphp
            <section class="photo-tile min-h-[9.5rem] p-6 flex items-end">
                <img src="{{ \App\Support\StockPhoto::scene('farmers') }}" alt="">
                <div class="flex-1">
                    <p class="text-sm text-[#ffe08a]">{{ __('কৃষক বিক্রেতা') }}</p>
                    <p class="text-xl font-bold">{{ $product->farmer->name }} <i class="fa-solid fa-circle-check text-[#b6f07a] text-base" title="{{ __('Verified') }}"></i></p>
                    <p class="text-sm text-brand-100"><i class="fa-solid fa-location-dot mr-1"></i>{{ $place($product->farmer->district) }}
                        @if($farmerRating['count']) <span class="ml-2"><i class="fa-solid fa-star text-[#f7c325]"></i> {{ $farmerRating['avg'] }} ({{ $farmerRating['count'] }} {{ __('Reviews') }})</span>@endif</p>
                </div>
            </section>
        </div>
    </div>

    <!-- Reviews -->
    <section class="glass rounded-[2rem] mt-10 p-6 sm:p-8 grid lg:grid-cols-12 gap-8 reveal">
        <div class="lg:col-span-7">
            <x-panel-head :title="__('Customer Reviews')" :subtitle="$bn ? 'সরাসরি ক্রেতাদের অভিজ্ঞতা ও রেটিং' : 'Real buyer ratings and feedback'" />
            @forelse($reviews as $rev)
                <div class="py-4 border-b border-brand-700/15 last:border-0">
                    <div class="flex justify-between gap-3"><strong class="text-slate-900">{{ $rev->user->name }}</strong><span class="text-amber-600" aria-label="{{ $rev->rating }}/5">{{ $stars($rev->rating) }}</span></div>
                    <p class="mt-1 text-slate-700 leading-relaxed">{{ $rev->comment }}</p>
                    <span class="text-xs text-slate-600">{{ $rev->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
                </div>
            @empty
                <x-empty icon="fa-star" :text="__('এখনো কোনো রিভিউ দেওয়া হয়নি। প্রথম রিভিউ দিন!')" />
            @endforelse
        </div>

        <div class="lg:col-span-5">
            @if($canReview)
                <form method="POST" action="{{ route('marketplace.review', $product->id) }}" class="rounded-3xl bg-white/60 p-6 space-y-4">
                    @csrf
                    <h3 class="text-lg font-bold text-slate-900">{{ __('Write a Review') }}</h3>
                    <div>
                        <label for="rating" class="block font-bold">{{ __('Rating') }}</label>
                        <select id="rating" name="rating" class="w-full px-3 rounded-xl border text-amber-700 font-bold">
                            @for($n = 5; $n; $n--)<option value="{{ $n }}">{{ $stars($n) }} ({{ $n }})</option>@endfor
                        </select>
                    </div>
                    <textarea name="comment" rows="4" required aria-label="{{ __('Write a Review') }}" placeholder="{{ __('ফসলের সতেজতা, মান ও কৃষকের ব্যবহার সম্পর্কে মতামত লিখুন...') }}" class="w-full p-3 rounded-xl border"></textarea>
                    <button type="submit" class="gradient-green px-6 py-3 rounded-xl text-white font-bold">{{ __('Write a Review') }}</button>
                </form>
            @else
                <p class="rounded-3xl bg-white/60 p-6 text-slate-700">
                    @auth {{ __('ফসলটি কিনে ডেলিভারি পাওয়ার পর আপনি রিভিউ দিতে পারবেন।') }}
                    @else {{ __('রিভিউ দিতে দয়া করে') }} <a href="{{ route('login') }}" class="font-bold text-brand-800 underline">{{ __('লগইন করুন') }}</a>। @endauth
                </p>
            @endif
        </div>
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-6">{{ __('একই ধরনের আরও ফসল') }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="reveal flex" style="--d:{{ $loop->index }}"><x-crop-card :crop="$related" class="w-full" /></div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
