@extends('layouts.app')

@section('title', __('Marketplace') . ' - KrishiSheba')

@section('content')
@php use App\Support\StockPhoto; $bn = app()->getLocale() === 'bn'; @endphp
<x-page-hero scene="seller" focus="50% 16%" :title="__('Marketplace')"
    :subtitle="$bn ? 'সরাসরি কৃষকের খামার থেকে তাজা ফসল কিনুন • কোনো দালাল বা মধ্যস্বত্বভোগী নেই' : 'Direct farm-to-table crop marketplace • Zero middleman price markup'">
    <p class="text-lg font-bold"><span class="text-5xl font-extrabold text-[#ffd75a]">{{ $products->total() }}</span> {{ $bn ? 'টি ফসল তালিকাভুক্ত' : 'approved crops listed' }}</p>
</x-page-hero>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10 mb-10 font-bangla">
    <!-- Search & Filter Controls -->
    <form method="GET" action="{{ route('marketplace.index') }}" class="glass rounded-[2rem] p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
        <div class="relative sm:col-span-2 lg:col-span-5">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-brand-700"></i>
            <input type="text" name="search" value="{{ request('search') }}" aria-label="{{ __('Search crops, vegetables, seeds...') }}" placeholder="{{ __('Search crops, vegetables, seeds...') }}" class="w-full pl-11 pr-4 rounded-2xl border">
        </div>
        <select name="category" aria-label="{{ __('Category') }}" class="lg:col-span-2 w-full px-3 rounded-2xl border">
            <option value="">{{ __('All Categories') }}</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $bn ? $cat->name_bn : $cat->name_en }}</option>
            @endforeach
        </select>
        <select name="district" aria-label="{{ __('District') }}" class="lg:col-span-2 w-full px-3 rounded-2xl border">
            <option value="">{{ __('All Districts') }}</option>
            @foreach($districts as $d)
                <option value="{{ $d }}" @selected(request('district') == $d)>{{ $bn ? config("districts.{$d}.bn", $d) : $d }}</option>
            @endforeach
        </select>
        <div class="flex gap-2 sm:col-span-2 lg:col-span-3">
            <select name="sort" aria-label="{{ __('সাজান') }}" class="w-full px-3 rounded-2xl border">
                <option value="latest">{{ __('Latest') }}</option>
                <option value="price_low" @selected(request('sort') == 'price_low')>{{ __('দাম: কম থেকে বেশি') }}</option>
                <option value="price_high" @selected(request('sort') == 'price_high')>{{ __('দাম: বেশি থেকে কম') }}</option>
            </select>
            <button type="submit" class="px-6 rounded-2xl gradient-green text-white font-bold whitespace-nowrap">{{ __('খুঁজুন') }}</button>
        </div>
    </form>

    <!-- Categories by picture -->
    <nav class="mt-5 flex gap-3 overflow-x-auto pb-2 pt-1 [scrollbar-width:none]">
        <a href="{{ route('marketplace.index') }}" @class(['chip', 'is-on' => !request('category')])><img src="{{ StockPhoto::scene('seller') }}" alt=""> {{ __('All Categories') }}</a>
        @foreach($categories as $cat)
            <a href="{{ route('marketplace.index', ['category' => $cat->id]) }}" @class(['chip', 'is-on' => request('category') == $cat->id])>
                <img src="{{ StockPhoto::crop(null, $cat->slug) }}" alt=""> {{ $bn ? $cat->name_bn : $cat->name_en }}
            </a>
        @endforeach
    </nav>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="reveal flex" style="--d:{{ $loop->index % 4 }}"><x-crop-card :crop="$product" class="w-full" show-stock /></div>
        @empty
            <x-empty icon="fa-basket-shopping" :text="__('কোনো ফসল পাওয়া যায়নি। ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন।')" class="col-span-full glass rounded-3xl" />
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $products->links() }}
    </div>
</div>
@endsection
