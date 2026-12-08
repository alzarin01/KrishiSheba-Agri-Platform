@extends('layouts.app')

@section('title', __('Buyer Dashboard') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-emerald-900 to-brand-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-bold text-brand-200">
                ক্রেতা ড্যাশবোর্ড • {{ $buyer->district }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-black font-bangla">
                {{ app()->getLocale() === 'bn' ? "স্বাগতম, {$buyer->name}" : "Welcome, {$buyer->name}" }}
            </h1>
            <p class="text-xs text-brand-200 font-bangla">
                কৃষকের সরাসরি ফসল ক্রয়ের মাধ্যমে আপনি কৃষকের মুখে হাসি ফোটাচ্ছেন।
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('marketplace.index') }}" class="px-5 py-3 rounded-2xl bg-white text-brand-950 font-bold text-xs shadow-md font-bangla">
                <i class="fa-solid fa-basket-shopping mr-1.5"></i> {{ __('Marketplace') }}
            </a>
            <a href="{{ route('buyer.orders') }}" class="px-5 py-3 rounded-2xl bg-brand-800 text-white font-bold text-xs shadow-md font-bangla">
                <i class="fa-solid fa-box mr-1.5"></i> {{ __('My Orders') }}
            </a>
        </div>
    </div>

    <!-- Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">মোট ক্রয় ব্যয়</span>
            <strong class="text-3xl font-black text-brand-700 mt-2 block">৳{{ number_format($totalSpent, 0) }}</strong>
            <span class="text-[11px] text-slate-400 block mt-1">সরাসরি কৃষকের প্রাপ্ত আয়</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">মোট সম্পন্ন অর্ডার</span>
            <strong class="text-3xl font-black text-slate-900 mt-2 block">{{ $totalOrders }}</strong>
            <span class="text-[11px] text-slate-400 block mt-1">সফলভাবে প্রাপ্ত খাদ্যপণ্য</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">চলমান অর্ডার</span>
            <strong class="text-3xl font-black text-amber-600 mt-2 block">{{ $pendingOrders }}</strong>
            <span class="text-[11px] text-slate-400 block mt-1">প্রক্রিয়াধীন / ডেলিভারিতে</span>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900 font-bangla">সাম্প্রতিক অর্ডারসমূহ</h3>
            <a href="{{ route('buyer.orders') }}" class="text-xs font-bold text-brand-700 hover:underline font-bangla">সকল অর্ডার &rarr;</a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($orders as $ord)
                <div class="py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <strong class="text-brand-800 font-mono text-xs block">{{ $ord->order_number }}</strong>
                        <span class="text-xs text-slate-500 font-bangla">{{ $ord->items->count() }} টি পণ্য • ৳{{ number_format($ord->grand_total, 0) }}</span>
                        <span class="text-[10px] text-slate-400 block">{{ $ord->created_at->format('d M, Y h:i A') }}</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $ord->order_status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($ord->order_status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-brand-50 text-brand-700') }}">
                            {{ __($ord->order_status) }}
                        </span>
                        <a href="{{ route('order.tracking', $ord->id) }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-slate-700 text-xs font-bold transition font-bangla">
                            {{ __('Track Order') }}
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-8 text-center italic font-bangla">আপনি এখনো কোনো অর্ডার করেননি।</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
