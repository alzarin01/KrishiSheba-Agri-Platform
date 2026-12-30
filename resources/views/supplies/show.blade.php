@extends('layouts.app')

@section('title', (app()->getLocale() === 'bn' ? $supply->name_bn : $supply->name_en) . ' - KrishiSheba')

@section('content')
@php $bn = app()->getLocale() === 'bn'; $name = $bn ? $supply->name_bn : $supply->name_en; @endphp
<div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 font-bangla" data-crop-page>
    <nav class="flex items-center gap-2 text-sm text-slate-700 mb-5">
        <a href="{{ route('home') }}" class="hover:underline">{{ __('Home') }}</a><i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('supplies.index') }}" class="hover:underline">{{ __('Supplies') }}</a><i class="fa-solid fa-chevron-right text-[10px]"></i>
        <strong class="truncate text-slate-900">{{ $name }}</strong>
    </nav>
    <div class="glass rounded-[2rem] p-3 grid grid-cols-1 lg:grid-cols-2 gap-3">
        <div class="crop-photo !m-0 !h-72 lg:!h-auto lg:min-h-[32rem] !rounded-[1.5rem]">
            <img src="{{ $supply->photo_url }}" alt="{{ $name }}" class="absolute inset-0" style="view-transition-name: crop-photo">
            <p class="absolute z-10 left-6 bottom-6 text-white font-semibold">{{ __($supply->category) }}@unless($supply->image_url) <span class="text-sm font-normal text-brand-100">• {{ __('প্রতীকী ছবি') }}</span>@endunless</p>
        </div>
        <div class="p-5 sm:p-8 flex flex-col justify-center">
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight text-slate-900">{{ $name }}</h1>
            @if($bn)<p class="mt-1 text-sm text-slate-600">{{ $supply->name_en }}</p>@endif
            <div class="mt-6 flex items-end justify-between gap-4 rounded-2xl p-5 bg-[linear-gradient(135deg,#ffe9a8,#f6c738)] text-[#3a2407]">
                <p><strong class="text-4xl font-extrabold">৳{{ number_format($supply->price, 2) }}</strong> <span class="font-semibold">/ {{ __($supply->unit) }}</span></p>
                <p class="text-right font-semibold">{{ $supply->stock + 0 }} {{ __($supply->unit) }} {{ __('মজুদ আছে') }}</p>
            </div>
            <p class="mt-6 text-slate-700 leading-relaxed">{{ $supply->description }}</p>
            <form method="POST" action="{{ route('cart.add') }}" data-cart-form class="mt-6 flex items-center gap-3">
                @csrf
                <input type="hidden" name="item_type" value="supply">
                <input type="hidden" name="supply_id" value="{{ $supply->id }}">
                <input type="number" name="quantity" value="1" min="1" max="{{ $supply->stock + 0 }}" required aria-label="{{ __('পরিমাণ') }}" class="w-24 text-center rounded-xl border font-bold">
                <button type="submit" class="gradient-green flex-1 py-4 rounded-2xl text-white font-bold"><i class="fa-solid fa-basket-shopping mr-1.5"></i> {{ __('Add to Cart') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
