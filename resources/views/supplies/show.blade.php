@extends('layouts.app')

@section('title', (app()->getLocale() === 'bn' ? $supply->name_bn : $supply->name_en) . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            
            <div class="md:col-span-5 rounded-2xl bg-slate-50 border border-slate-200 p-6 flex items-center justify-center h-80">
                @if($supply->image_url)
                    <img src="{{ $supply->image_url }}" alt="{{ $supply->name_en }}" class="max-h-full object-contain">
                @else
                    <div class="w-24 h-24 rounded-2xl gradient-green flex items-center justify-center text-white text-5xl">
                        <i class="fa-solid fa-seedling"></i>
                    </div>
                @endif
            </div>

            <div class="md:col-span-7 space-y-4">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full">
                    {{ $supply->category }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-bangla">
                    {{ app()->getLocale() === 'bn' ? $supply->name_bn : $supply->name_en }}
                </h1>
                <p class="text-xs text-slate-400">English Title: {{ $supply->name_en }}</p>

                <div class="flex items-baseline gap-2 py-3 border-y border-slate-100">
                    <span class="text-3xl font-black text-brand-800">৳{{ number_format($supply->price, 2) }}</span>
                    <span class="text-xs text-slate-500 font-semibold">/ {{ $supply->unit }}</span>
                    <span class="ml-4 text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                        {{ $supply->stock }} {{ $supply->unit }} মজুদ আছে
                    </span>
                </div>

                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-bangla">
                    {{ $supply->description }}
                </p>

                <form method="POST" action="{{ route('cart.add') }}" class="pt-4 flex items-center gap-4">
                    @csrf
                    <input type="hidden" name="item_type" value="supply">
                    <input type="hidden" name="supply_id" value="{{ $supply->id }}">

                    <div class="flex items-center rounded-xl border border-slate-300 w-32 overflow-hidden">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $supply->stock }}" required
                               class="w-full text-center py-2 text-sm font-bold text-slate-800 focus:outline-none">
                    </div>

                    <button type="submit" class="flex-1 py-3.5 rounded-xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/30 hover:scale-[1.01] transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cart-plus"></i>
                        <span>{{ __('Add to Cart') }}</span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
