@extends('layouts.app')

@section('title', __('Supplies') . ' - KrishiSheba')

@section('content')
<div class="py-8 bg-brand-50/50 border-b border-brand-100 mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 font-bangla">{{ __('Supplies') }}</h1>
                <p class="text-xs sm:text-sm text-slate-600 font-bangla">
                    {{ app()->getLocale() === 'bn' ? 'প্রশাসক কর্তৃক যাচাইকৃত খাঁটি বীজ, সুষম সার ও আধুনিক কৃষি সরঞ্জাম' : 'Admin certified authentic seeds, fertilizers, and farming tools' }}
                </p>
            </div>
            <span class="px-3.5 py-1.5 rounded-full bg-white border border-brand-200 text-brand-800 text-xs font-bold font-bangla shadow-sm">
                <i class="fa-solid fa-certificate text-brand-600 mr-1"></i> বিএডিসি ও কৃষি সম্প্রসারণ অধিদপ্তর অনুমোদিত মান
            </span>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mt-6">
            <a href="{{ route('supplies.index') }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ !request('category') ? 'gradient-green text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                {{ __('All Categories') }}
            </a>
            <a href="{{ route('supplies.index', ['category' => 'seed']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('category') === 'seed' ? 'gradient-green text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                বীজ (Certified Seeds)
            </a>
            <a href="{{ route('supplies.index', ['category' => 'fertilizer']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('category') === 'fertilizer' ? 'gradient-green text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                সার ও কম্পোস্ট (Fertilizer)
            </a>
            <a href="{{ route('supplies.index', ['category' => 'tool']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('category') === 'tool' ? 'gradient-green text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                যন্ত্রপাতি ও স্প্রেয়ার (Tools)
            </a>
            <a href="{{ route('supplies.index', ['category' => 'pesticide']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ request('category') === 'pesticide' ? 'gradient-green text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
                জৈব বালাইনাশক (Bio-Pesticide)
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($supplies as $supply)
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition group flex flex-col justify-between">
                <div>
                    <!-- Image Box -->
                    <div class="relative h-44 bg-slate-100 overflow-hidden flex items-center justify-center p-4">
                        @if($supply->image_url)
                            <img src="{{ $supply->image_url }}" alt="{{ $supply->name_en }}" class="w-full h-full object-cover rounded-2xl">
                        @else
                            <div class="w-16 h-16 rounded-2xl gradient-green flex items-center justify-center text-white text-3xl">
                                <i class="fa-solid fa-seedling"></i>
                            </div>
                        @endif

                        <span class="absolute top-3 left-3 bg-brand-800 text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">
                            {{ $supply->category }}
                        </span>
                    </div>

                    <!-- Details -->
                    <div class="p-5">
                        <h3 class="text-sm font-bold text-slate-900 group-hover:text-brand-700 transition font-bangla line-clamp-1">
                            <a href="{{ route('supplies.show', $supply->id) }}">
                                {{ app()->getLocale() === 'bn' ? $supply->name_bn : $supply->name_en }}
                            </a>
                        </h3>
                        <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">
                            {{ $supply->description }}
                        </p>
                        <span class="text-[11px] text-slate-400 mt-2 block">
                            মজুদ: <strong class="text-slate-700">{{ $supply->stock }} {{ $supply->unit }}</strong>
                        </span>
                    </div>
                </div>

                <div class="p-5 pt-0 border-t border-slate-100 flex items-center justify-between mt-2">
                    <div>
                        <span class="text-lg font-black text-brand-700">৳{{ number_format($supply->price, 0) }}</span>
                        <span class="text-xs text-slate-400">/{{ $supply->unit }}</span>
                    </div>

                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="item_type" value="supply">
                        <input type="hidden" name="supply_id" value="{{ $supply->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="p-2.5 rounded-xl bg-brand-50 text-brand-700 hover:bg-brand-600 hover:text-white transition font-bold text-xs flex items-center gap-1.5">
                            <i class="fa-solid fa-cart-plus"></i>
                            <span>{{ __('Add to Cart') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-3xl border border-slate-200">
                <i class="fa-solid fa-boxes-stacked text-5xl text-slate-300 mb-3"></i>
                <p class="text-slate-500 font-bangla">এই বিভাগে কোনো কৃষি উপকরণ পাওয়া যায়নি।</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
