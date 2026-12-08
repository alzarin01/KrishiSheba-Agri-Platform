@extends('layouts.app')

@section('title', __('Farmer Dashboard') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    
    <!-- Welcome Banner with Consultation Pass Countdown -->
    <div class="bg-gradient-to-r from-brand-900 via-brand-800 to-emerald-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2">
            <span class="bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-brand-200">
                কৃষক ড্যাশবোর্ড • {{ $farmer->district }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-black font-bangla">
                {{ app()->getLocale() === 'bn' ? "স্বাগতম, {$farmer->name}" : "Welcome, {$farmer->name}" }}
            </h1>
            <p class="text-xs text-brand-200 font-bangla">
                {{ __('slogan') }} — আপনার ফসল সরাসরি ভোক্তাদের কাছে পৌঁছে দিন।
            </p>
        </div>

        <!-- 7-Day Consultation Pass Countdown Widget (CSE412 Core Requirement) -->
        <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/15 w-full md:w-auto text-center md:text-right space-y-1">
            <span class="text-[10px] uppercase tracking-wider text-brand-200 block font-bold font-bangla">
                {{ __('Consultation Pass') }}
            </span>
            @if($farmer->hasActiveConsultation())
                <div class="flex items-center justify-center md:justify-end gap-2 text-emerald-300">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <strong class="text-sm font-black font-bangla">{{ __('Pass Active') }}</strong>
                </div>
                <p class="text-xs text-white font-mono">
                    {{ $farmer->consultationDaysLeft() }} {{ __('Days Left') }} ({{ $farmer->session_expires_at->format('d M, Y') }})
                </p>
                <div class="pt-2 flex gap-2 justify-center md:justify-end">
                    <a href="{{ route('farmer.advice.ask') }}" class="px-3 py-1.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-xs shadow-sm font-bangla">
                        <i class="fa-solid fa-comment-dots mr-1"></i> {{ __('Ask an Expert') }}
                    </a>
                    <a href="{{ route('farmer.chat') }}" class="px-3 py-1.5 rounded-xl bg-white text-brand-900 font-bold text-xs shadow-sm font-bangla">
                        <i class="fa-solid fa-comments mr-1"></i> {{ __('Direct Chat') }}
                    </a>
                </div>
            @else
                <div class="text-amber-300 text-xs font-bold font-bangla">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ __('Pass Expired') }}
                </div>
                <p class="text-[11px] text-brand-200">১০০ টাকায় ৭ দিনের পরামর্শ আনলক করুন</p>
                <div class="pt-2">
                    <a href="{{ route('farmer.consultation.pass') }}" class="inline-block px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-brand-950 font-black text-xs shadow-md font-bangla">
                        <i class="fa-solid fa-bolt mr-1"></i> {{ __('Unlock Pass') }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold font-bangla">মোট তালিকাভুক্ত ফসল</span>
                <i class="fa-solid fa-wheat-awn text-brand-600"></i>
            </div>
            <strong class="text-2xl font-black text-slate-900">{{ $cropsCount }}</strong>
            <span class="text-[10px] text-slate-400 block mt-1">সর্বমোট ফসল</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold font-bangla">বাজারে সক্রিয় ফসল</span>
                <i class="fa-solid fa-check-double text-emerald-600"></i>
            </div>
            <strong class="text-2xl font-black text-emerald-600">{{ $approvedCrops }}</strong>
            <span class="text-[10px] text-slate-400 block mt-1">ভোক্তারা ক্রয় করতে পারছেন</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold font-bangla">অনুমোদনের অপেক্ষায়</span>
                <i class="fa-solid fa-clock-rotate-left text-amber-500"></i>
            </div>
            <strong class="text-2xl font-black text-amber-600">{{ $pendingCrops }}</strong>
            <span class="text-[10px] text-slate-400 block mt-1">প্রশাসক যাচাই করছেন</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold font-bangla">{{ __('Total Sales') }}</span>
                <i class="fa-solid fa-bangladeshi-taka-sign text-brand-700"></i>
            </div>
            <strong class="text-2xl font-black text-brand-700">৳{{ number_format($totalSales, 0) }}</strong>
            <span class="text-[10px] text-slate-400 block mt-1">সরাসরি বিক্রয়লব্ধ আয়</span>
        </div>
    </div>

    <!-- Quick Action Navigation Tabs -->
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('farmer.crops.create') }}" class="px-5 py-3 rounded-2xl text-white font-bold text-xs gradient-green shadow-md shadow-brand-600/20 hover:scale-105 transition flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-plus"></i>
            <span>নতুন ফসল যোগ করুন</span>
        </a>
        <a href="{{ route('farmer.crops') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 hover:border-brand-300 text-slate-800 font-bold text-xs shadow-sm transition flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-list-check text-brand-600"></i>
            <span>আমার ফসল ইনভেন্টরি</span>
        </a>
        <a href="{{ route('farmer.orders') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 hover:border-brand-300 text-slate-800 font-bold text-xs shadow-sm transition flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-box text-brand-600"></i>
            <span>আগত অর্ডারসমূহ</span>
        </a>
        <a href="{{ route('farmer.advice') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 hover:border-brand-300 text-slate-800 font-bold text-xs shadow-sm transition flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-user-doctor text-brand-600"></i>
            <span>বিশেষজ্ঞ পরামর্শ ফোরাম</span>
        </a>
    </div>

    <!-- Recent Orders & Recent Advice Q&A Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 font-bangla">সাম্প্রতিক প্রাপ্ত অর্ডারসমূহ</h3>
                <a href="{{ route('farmer.orders') }}" class="text-xs font-bold text-brand-700 hover:underline font-bangla">সব দেখুন &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($recentOrders as $item)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-slate-800 block">{{ $item->item_name }}</span>
                            <span class="text-slate-400">ক্রেতা: {{ $item->order->shipping_name }} • {{ $item->quantity }} {{ $item->unit }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-brand-700 block">৳{{ number_format($item->subtotal, 0) }}</span>
                            @php $itemStatus = $item->item_status ?: 'pending'; @endphp
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $itemStatus === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($itemStatus === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-brand-50 text-brand-700') }}">
                                {{ __($itemStatus) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-6 text-center italic font-bangla">এখনো কোনো অর্ডার আসেনি।</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Advice Q&A -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900 font-bangla">বিশেষজ্ঞ পরামর্শের প্রশ্নোত্তর</h3>
                <a href="{{ route('farmer.advice') }}" class="text-xs font-bold text-brand-700 hover:underline font-bangla">সব দেখুন &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($recentAdvice as $adv)
                    <div class="py-3 text-xs space-y-1">
                        <div class="flex items-center justify-between">
                            <strong class="text-slate-800 font-bangla">{{ $adv->crop_name }}: {{ $adv->title }}</strong>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $adv->status === 'answered' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $adv->status === 'answered' ? 'উত্তর দেওয়া হয়েছে' : 'অপেক্ষমাণ' }}
                            </span>
                        </div>
                        @if($adv->expert_reply)
                            <p class="text-slate-600 line-clamp-2 italic font-bangla bg-slate-50 p-2 rounded-xl border border-slate-100">
                                "{{ $adv->expert_reply }}"
                            </p>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-6 text-center italic font-bangla">এখনো কোনো প্রশ্ন করেননি।</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
