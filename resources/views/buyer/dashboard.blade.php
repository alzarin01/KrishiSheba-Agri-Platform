@extends('layouts.app')

@section('title', __('Buyer Dashboard') . ' - KrishiSheba')

@section('content')
@php $bn = app()->getLocale() === 'bn'; @endphp
<div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7 font-bangla">
    <x-banner scene="seller" focus="50% 28%"
        :note="__('ক্রেতা ড্যাশবোর্ড') . ' • ' . __($buyer->district)"
        :title="$bn ? 'স্বাগতম, ' . $buyer->name : 'Welcome, ' . $buyer->name"
        :subtitle="__('কৃষকের সরাসরি ফসল ক্রয়ের মাধ্যমে আপনি কৃষকের মুখে হাসি ফোটাচ্ছেন।')">
        <a href="{{ route('marketplace.index') }}" class="btn-mustard inline-block px-7 py-4 rounded-2xl font-bold"><i class="fa-solid fa-basket-shopping mr-1.5"></i> {{ __('Marketplace') }}</a>
    </x-banner>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <x-stat stage="young" :label="__('চলমান অর্ডার')" :value="$pendingOrders" :note="__('প্রক্রিয়াধীন / ডেলিভারিতে')" />
        <x-stat stage="ripe" :label="__('মোট সম্পন্ন অর্ডার')" :value="$totalOrders" :note="__('সফলভাবে প্রাপ্ত খাদ্যপণ্য')" style="--d:1" />
        <x-stat stage="sheaf" :label="__('মোট ক্রয় ব্যয়')" :value="'৳' . number_format($totalSpent, 0)" :note="__('সরাসরি কৃষকের প্রাপ্ত আয়')" style="--d:2" />
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7">
        <section class="lg:col-span-8 glass rounded-[2rem] p-6 sm:p-8 reveal">
            <x-panel-head :title="__('সাম্প্রতিক অর্ডারসমূহ')" :href="route('buyer.orders')" :link="__('সকল অর্ডার')" />
            @forelse($orders as $ord)
                <a href="{{ route('order.tracking', $ord->id) }}" class="group py-4 px-2 -mx-2 rounded-2xl flex items-center gap-4 hover:bg-white/60 transition">
                    <span class="flex shrink-0">
                        @foreach($ord->items->take(3) as $item)
                            <img src="{{ $item->photo_url }}" alt="" class="w-14 h-14 rounded-2xl object-cover border-2 border-white {{ $loop->first ? '' : '-ml-7' }}">
                        @endforeach
                    </span>
                    <span class="flex-1 min-w-0">
                        <strong class="block text-slate-900 truncate">{{ $ord->items->pluck('item_name')->join(', ') }}</strong>
                        <span class="block text-xs text-slate-600">{{ $ord->order_number }} • {{ $ord->created_at->format('d M, Y') }}</span>
                    </span>
                    <span class="text-right shrink-0"><strong class="block text-lg font-extrabold text-brand-800">৳{{ number_format($ord->grand_total, 0) }}</strong><x-status-badge :status="$ord->order_status" /></span>
                    <i class="fa-solid fa-chevron-right text-brand-700 group-hover:translate-x-1 transition hidden sm:block"></i>
                </a>
            @empty
                <x-empty icon="fa-basket-shopping" :text="__('আপনি এখনো কোনো অর্ডার করেননি।')" />
            @endforelse
        </section>

        <nav class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 auto-rows-[minmax(9.5rem,1fr)] gap-4 reveal" style="--d:1">
            <x-nav-tile :href="route('buyer.orders')" scene="river" icon="fa-box" :label="__('My Orders')" />
            <x-nav-tile :href="route('market.prices')" scene="brinjal-pickers" icon="fa-chart-line" :label="__('Market Prices')" />
            <x-nav-tile :href="route('supplies.index')" scene="transplanting" icon="fa-tractor" :label="__('Supplies')" class="col-span-2 lg:col-span-1" />
        </nav>
    </div>
</div>
@endsection
