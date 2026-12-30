@extends('layouts.app')

@section('title', __('Supplies') . ' - KrishiSheba')

@section('content')
@php use App\Support\StockPhoto; $bn = app()->getLocale() === 'bn'; @endphp
<x-page-hero scene="transplanting" :title="__('Supplies')"
    :subtitle="$bn ? 'প্রশাসক কর্তৃক যাচাইকৃত খাঁটি বীজ, সুষম সার ও আধুনিক কৃষি সরঞ্জাম' : 'Admin certified authentic seeds, fertilizers, and farming tools'"
    :note="__('বিএডিসি ও কৃষি সম্প্রসারণ অধিদপ্তর অনুমোদিত মান')" />

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 font-bangla">
    <nav class="py-8 flex gap-3 overflow-x-auto [scrollbar-width:none]">
        <a href="{{ route('supplies.index') }}" @class(['chip', 'is-on' => !request('category')])><img src="{{ StockPhoto::scene('transplanting') }}" alt=""> {{ __('All Categories') }}</a>
        @foreach(['seed' => 'বীজ (Certified Seeds)', 'fertilizer' => 'সার ও কম্পোস্ট (Fertilizer)', 'tool' => 'যন্ত্রপাতি ও স্প্রেয়ার (Tools)', 'pesticide' => 'জৈব বালাইনাশক (Bio-Pesticide)'] as $type => $label)
            <a href="{{ route('supplies.index', ['category' => $type]) }}" @class(['chip', 'is-on' => request('category') === $type])><img src="{{ StockPhoto::supply(null, $type) }}" alt=""> {{ __($label) }}</a>
        @endforeach
    </nav>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($supplies as $supply)
            <div class="reveal flex" style="--d:{{ $loop->index % 4 }}"><x-supply-card :supply="$supply" class="w-full" /></div>
        @empty
            <x-empty icon="fa-boxes-stacked" :text="__('এই বিভাগে কোনো কৃষি উপকরণ পাওয়া যায়নি।')" class="col-span-full glass rounded-3xl" />
        @endforelse
    </div>
</div>
@endsection
