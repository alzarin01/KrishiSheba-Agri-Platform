@extends('layouts.app')

@section('title', __('Admin Panel') . ' - KrishiSheba')

@section('content')
<div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7 font-bangla">
    <x-banner scene="aerial-paddy" focus="60% 40%" :note="__('সেন্ট্রাল অ্যাডমিন কন্ট্রোল প্যানেল')"
        :title="app()->getLocale() === 'bn' ? 'কৃষিসেবা প্রশাসনিক ড্যাশবোর্ড' : 'KrishiSheba Central Administration'"
        :subtitle="__('প্ল্যাটফর্ম অ্যানালিটিক্স, ফসল মডারেশন কিউ, এবং সার-বীজ উপকরণ ব্যবস্থাপনা')">
        <a href="{{ route('admin.supplies.create') }}" class="btn-mustard inline-block px-7 py-4 rounded-2xl font-bold"><i class="fa-solid fa-plus mr-1.5"></i> {{ __('নতুন উপকরণ যোগ') }}</a>
    </x-banner>

    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <x-stat stage="young" :label="__('অনুমোদন অপেক্ষমাণ ফসল')" :value="$stats['pending_crops']" :note="__('মডারেশন প্রয়োজন')" :href="route('admin.crops.moderation')" />
        <x-stat stage="sprout" :label="__('নিবন্ধিত কৃষক')" :value="$stats['total_farmers']" :note="__('যাচাইকৃত কৃষক সদস্য')" :href="route('admin.users', ['role' => 'farmer'])" style="--d:1" />
        <x-stat stage="ripe" :label="__('পরামর্শ পাস আয় (১০০৳)')" :value="'৳' . number_format($stats['consultation_revenue'], 0)" :note="__('৭ দিনের সাবস্ক্রিপশন ফি')" style="--d:2" />
        <x-stat stage="sheaf" :label="__('মোট বাজার লেনদেন')" :value="'৳' . number_format($stats['total_order_revenue'], 0)" :note="$stats['total_orders'] . ' ' . __('টি অর্ডার থেকে প্রাপ্ত')" style="--d:3" />
    </section>

    <!-- Things waiting for an admin -->
    <section class="glass rounded-[2rem] p-3 sm:p-4 grid grid-cols-2 lg:grid-cols-4 reveal">
        @foreach([
            [route('admin.payments', ['status' => 'pending']), 'fa-money-check-dollar', __('যাচাই বাকি পেমেন্ট'), $stats['pending_payments'], __('TrxID মিলিয়ে দেখুন')],
            [route('admin.orders', ['type' => 'supply']), 'fa-truck-fast', __('চলমান উপকরণ ডেলিভারি'), $stats['open_supply_items'], __('স্ট্যাটাস আপডেট করুন')],
            [route('admin.users', ['role' => 'expert']), 'fa-user-check', __('যাচাই বাকি বিশেষজ্ঞ'), $stats['pending_experts'], __('মোট বিশেষজ্ঞ') . ': ' . $stats['total_experts']],
            [route('admin.supplies'), 'fa-boxes-stacked', __('সক্রিয় উপকরণ'), $stats['total_supplies'], __('মজুদ কম') . ': ' . $stats['low_stock_supplies']],
        ] as [$url, $icon, $title, $count, $note])
            <a href="{{ $url }}" class="p-4 rounded-3xl hover:bg-white/65 transition flex items-start gap-4">
                <i class="fa-solid {{ $icon }} text-2xl text-brand-700 mt-1"></i>
                <span><strong class="block text-3xl font-extrabold text-slate-900" data-count>{{ $count }}</strong><span class="block font-semibold text-slate-800 leading-snug">{{ $title }}</span><span class="block text-xs text-slate-600 mt-0.5">{{ $note }}</span></span>
            </a>
        @endforeach
    </section>

    <!-- Pending Crops Approval Queue (Core CSE412 Requirement) -->
    <section class="glass rounded-[2rem] p-6 sm:p-8 reveal">
        <x-panel-head :title="__('অনুমোদন অপেক্ষমাণ ফসল তালিকা (Pending Moderation)')" :subtitle="__('কৃষকদের তালিকাভুক্ত ফসল যাচাই করে বাজারে প্রকাশ বা প্রত্যাখ্যান করুন')" :href="route('admin.crops.moderation')" />
        <div class="divide-y divide-brand-700/15">
            @forelse($pendingCropsList as $crop)
                <div class="py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-20 h-20 rounded-2xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                            <img src="{{ $crop->photo_url }}" alt="{{ $crop->name_en }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-brand-700 bg-brand-50 px-2 py-0.5 rounded font-bangla">
                                {{ $crop->category ? (app()->getLocale() === 'bn' ? $crop->category->name_bn : $crop->category->name_en) : __('সাধারণ') }}
                            </span>
                            <h4 class="text-lg font-bold text-slate-900 mt-1 font-bangla">{{ app()->getLocale() === 'bn' ? $crop->name_bn : $crop->name_en }}</h4>
                            <p class="text-xs text-slate-500 font-bangla">
                                {{ __('কৃষক') }}: <strong>{{ $crop->farmer->name }}</strong> ({{ __($crop->district) }}) • {{ __('দর') }}: <strong>৳{{ $crop->price }}/{{ __($crop->unit) }}</strong> • {{ __('মজুদ') }}: {{ $crop->stock + 0 }} {{ __($crop->unit) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <!-- 1-Click Approve -->
                        <form method="POST" action="{{ route('admin.crops.approve', $crop->id) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl gradient-green text-white font-bold text-xs shadow-sm hover:shadow transition flex items-center gap-1 font-bangla">
                                <i class="fa-solid fa-check"></i> {{ __('অনুমোদন করুন') }}
                            </button>
                        </form>

                        <!-- Reject Modal Button -->
                        <form method="POST" action="{{ route('admin.crops.reject', $crop->id) }}" onsubmit="const r = prompt(@js(__('প্রত্যাখ্যানের কারণ লিখুন:'))); if (!r) return false; this.admin_notes.value = r; return true;">
                            @csrf
                            <input type="hidden" name="admin_notes">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 font-bold text-xs transition font-bangla">
                                {{ __('প্রত্যাখ্যান') }}
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <x-empty icon="fa-circle-check" :text="__('বর্তমানে অনুমোদনের অপেক্ষায় কোনো ফসল নেই।')" />
            @endforelse
        </div>
    </section>

    <nav class="grid grid-cols-2 lg:grid-cols-3 auto-rows-[10rem] gap-4 reveal">
        <x-nav-tile :href="route('admin.crops.moderation')" scene="harvest" icon="fa-wheat-awn" :label="__('ফসল মডারেশন কিউ')" :badge="$stats['pending_crops'] ?: null" />
        <x-nav-tile :href="route('admin.supplies')" scene="compost" icon="fa-boxes-stacked" :label="__('কৃষি উপকরণ রেজিস্ট্রি')" />
        <x-nav-tile :href="route('admin.orders')" scene="river" icon="fa-truck-fast" :label="__('অর্ডার ব্যবস্থাপনা')" />
        <x-nav-tile :href="route('admin.market-prices')" scene="brinjal-pickers" icon="fa-chart-line" :label="__('বাজার দর ব্যবস্থাপনা')" />
        <x-nav-tile :href="route('admin.payments')" scene="sunset-paddy" icon="fa-money-check-dollar" :label="__('পেমেন্ট ও TrxID লগ')" :badge="$stats['pending_payments'] ?: null" />
        <x-nav-tile :href="route('admin.users')" scene="farmers" icon="fa-users" :label="__('ব্যবহারকারী তালিকা')" />
    </nav>
</div>
@endsection
