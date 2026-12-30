@extends('layouts.app')

@section('title', __('Farmer Dashboard') . ' - KrishiSheba')

@section('content')
@php
    use App\Support\StockPhoto;
    $bn = app()->getLocale() === 'bn';
    $active = $farmer->hasActiveConsultation();
    $daysLeft = $active ? $farmer->consultationDaysLeft() : 0;
@endphp
<div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7 font-bangla">

    <!-- Greeting over the farmer's own kind of morning -->
    <section class="hero kantha rounded-[2rem] shadow-2xl shadow-brand-950/40 reveal">
        <img src="{{ StockPhoto::scene('mustard-cart') }}" alt="" class="absolute inset-0 -z-10 w-full h-full object-cover object-[70%_70%]">
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(95deg,rgba(9,38,12,.90),rgba(14,56,18,.62)_48%,rgba(14,56,18,.12))]"></div>
        <div class="p-7 sm:p-10 pb-24 sm:pb-28 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
            <div>
                <p class="text-[#ffe08a] font-semibold"><i class="fa-solid fa-location-dot mr-1"></i>{{ __('কৃষক ড্যাশবোর্ড') }} • {{ $bn ? (config("districts.{$farmer->district}.bn") ?? $farmer->district) : $farmer->district }}</p>
                <h1 class="mt-2 text-3xl sm:text-5xl font-bold leading-tight">{{ $bn ? "স্বাগতম, {$farmer->name}" : "Welcome, {$farmer->name}" }}</h1>
                <p class="mt-3 text-brand-50 max-w-lg">{{ __('slogan') }} — {{ __('আপনার ফসল সরাসরি ভোক্তাদের কাছে পৌঁছে দিন।') }}</p>
            </div>

            <!-- 7-Day Consultation Pass (CSE412 Core Requirement): one seedling per day left -->
            <div class="glass-dark rounded-3xl p-5 w-full md:w-80 shrink-0">
                <div class="flex justify-between items-center">
                    <span class="font-bold">{{ __('Consultation Pass') }}</span>
                    @if($active)
                        <span class="text-sm font-bold text-[#b6f07a]"><i class="fa-solid fa-circle-check mr-1"></i>{{ __('Pass Active') }}</span>
                    @else
                        <span class="text-sm font-bold text-[#ffd75a]"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ __('Pass Expired') }}</span>
                    @endif
                </div>
                <div class="seedlings mt-3" aria-hidden="true">
                    @for($d = 0; $d < 7; $d++)<i class="fa-solid fa-seedling {{ $d < $daysLeft ? 'on' : '' }}" style="--i:{{ $d }}"></i>@endfor
                </div>
                @if($active)
                    <p class="mt-3 text-sm">{{ $daysLeft }} {{ __('Days Left') }} ({{ $farmer->session_expires_at->format('d M, Y') }})</p>
                    <div class="mt-3 flex gap-2">
                        <a href="{{ route('farmer.advice.ask') }}" class="btn-mustard flex-1 text-center px-3 py-2.5 rounded-xl font-bold text-sm"><i class="fa-solid fa-comment-dots mr-1"></i> {{ __('Ask an Expert') }}</a>
                        <a href="{{ route('farmer.chat') }}" class="btn-glass flex-1 text-center px-3 py-2.5 rounded-xl font-bold text-sm"><i class="fa-solid fa-comments mr-1"></i> {{ __('Direct Chat') }}</a>
                    </div>
                @else
                    <p class="mt-3 text-sm text-brand-50">{{ __('১০০ টাকায় ৭ দিনের পরামর্শ আনলক করুন') }}</p>
                    <a href="{{ route('farmer.consultation.pass') }}" class="btn-mustard mt-3 block text-center px-4 py-2.5 rounded-xl font-bold"><i class="fa-solid fa-unlock-keyhole mr-1"></i> {{ __('Unlock Pass') }}</a>
                @endif
            </div>
        </div>
        <canvas class="paddy-canvas !h-28" data-paddy data-tone="dark" aria-hidden="true"></canvas>
    </section>

    <!-- Numbers, as four ages of the same plant -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        @foreach([
            ['sprout', 'মোট তালিকাভুক্ত ফসল', $cropsCount, 'সর্বমোট ফসল'],
            ['young', 'অনুমোদনের অপেক্ষায়', $pendingCrops, 'প্রশাসক যাচাই করছেন'],
            ['ripe', 'বাজারে সক্রিয় ফসল', $approvedCrops, 'ভোক্তারা ক্রয় করতে পারছেন'],
            ['sheaf', 'Total Sales', '৳' . number_format($totalSales, 0), 'সরাসরি বিক্রয়লব্ধ আয়'],
        ] as [$stage, $label, $value, $note])
            <x-stat :stage="$stage" :label="__($label)" :value="$value" :note="__($note)" style="--d:{{ $loop->index }}" />
        @endforeach
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7">
        <x-weather-widget :weather="$weather" :district="$weatherDistrict" class="lg:col-span-7 reveal" />

        <!-- Quick actions -->
        <nav class="lg:col-span-5 grid grid-cols-2 auto-rows-[minmax(9.5rem,1fr)] gap-4 reveal" style="--d:1">
            @foreach([
                ['farmer.crops.create', 'transplanting', 'fa-plus', 'নতুন ফসল যোগ করুন'],
                ['farmer.crops', 'harvest', 'fa-wheat-awn', 'আমার ফসল ইনভেন্টরি'],
                ['farmer.orders', 'seller', 'fa-basket-shopping', 'আগত অর্ডারসমূহ'],
                ['farmer.advice', 'leaf', 'fa-user-doctor', 'বিশেষজ্ঞ পরামর্শ ফোরাম'],
            ] as [$to, $scene, $icon, $label])
                <a href="{{ route($to) }}" class="photo-tile">
                    <img src="{{ StockPhoto::scene($scene) }}" alt="">
                    <span class="absolute inset-x-5 bottom-4 font-bold text-lg leading-snug"><i class="fa-solid {{ $icon }} block mb-1.5 text-xl text-[#ffd75a]"></i>{{ __($label) }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
        <!-- Recent Orders -->
        <section class="glass rounded-[2rem] p-6 sm:p-8 reveal">
            <div class="flex justify-between items-center gap-4 pb-4 border-b-2 border-dashed border-brand-700/25">
                <h2 class="text-xl font-bold text-slate-900">{{ __('সাম্প্রতিক প্রাপ্ত অর্ডারসমূহ') }}</h2>
                <a href="{{ route('farmer.orders') }}" class="text-sm font-bold text-brand-800 hover:underline whitespace-nowrap">{{ __('সব দেখুন') }} <i class="fa-solid fa-arrow-right text-xs"></i></a>
            </div>
            @forelse($recentOrders as $item)
                <div class="py-3.5 flex items-center gap-4 border-b border-brand-700/15 last:border-0">
                    <img src="{{ $item->photo_url }}" alt="" class="w-14 h-14 rounded-2xl object-cover shrink-0">
                    <div class="flex-1 min-w-0">
                        <span class="font-bold text-slate-900 block truncate">{{ $item->item_name }}</span>
                        <span class="text-sm text-slate-600">{{ __('ক্রেতা') }}: {{ $item->order->shipping_name }} • {{ $item->quantity }} {{ __($item->unit) }}</span>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="font-extrabold text-brand-800 block">৳{{ number_format($item->subtotal, 0) }}</span>
                        <x-status-badge :status="$item->item_status ?: 'pending'" />
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-slate-700">
                    <i class="fa-solid fa-basket-shopping text-4xl text-brand-600 mb-3"></i>
                    <p>{{ __('এখনো কোনো অর্ডার আসেনি।') }}</p>
                </div>
            @endforelse
        </section>

        <!-- Recent Advice Q&A -->
        <section class="glass rounded-[2rem] p-6 sm:p-8 reveal" style="--d:1">
            <div class="flex justify-between items-center gap-4 pb-4 border-b-2 border-dashed border-brand-700/25">
                <h2 class="text-xl font-bold text-slate-900">{{ __('বিশেষজ্ঞ পরামর্শের প্রশ্নোত্তর') }}</h2>
                <a href="{{ route('farmer.advice') }}" class="text-sm font-bold text-brand-800 hover:underline whitespace-nowrap">{{ __('সব দেখুন') }} <i class="fa-solid fa-arrow-right text-xs"></i></a>
            </div>
            @forelse($recentAdvice as $adv)
                <div class="py-4 border-b border-brand-700/15 last:border-0">
                    <div class="flex items-start gap-4">
                        <img src="{{ StockPhoto::crop($adv->crop_name) }}" alt="" class="w-14 h-14 rounded-2xl object-cover shrink-0">
                        <div class="flex-1 min-w-0">
                            <strong class="text-slate-900">{{ $adv->crop_name }}: {{ $adv->title }}</strong>
                            <span class="block mt-1 text-xs font-bold {{ $adv->status === 'answered' ? 'text-brand-700' : 'text-[#7a5200]' }}">
                                <i class="fa-solid {{ $adv->status === 'answered' ? 'fa-circle-check' : 'fa-hourglass-half' }} mr-1"></i>{{ $adv->status === 'answered' ? __('উত্তর দেওয়া হয়েছে') : __('অপেক্ষমাণ') }}
                            </span>
                        </div>
                    </div>
                    @if($adv->expert_reply)
                        <div class="mt-3 text-sm text-slate-700 bg-white/60 p-3.5 rounded-2xl"><p class="line-clamp-2"><i class="fa-solid fa-user-doctor text-brand-700 mr-1.5"></i>{{ $adv->expert_reply }}</p></div>
                    @endif
                </div>
            @empty
                <div class="py-10 text-center text-slate-700">
                    <i class="fa-solid fa-comments text-4xl text-brand-600 mb-3"></i>
                    <p>{{ __('এখনো কোনো প্রশ্ন করেননি।') }}</p>
                </div>
            @endforelse
        </section>
    </div>
</div>
@endsection
