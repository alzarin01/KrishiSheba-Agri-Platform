@extends('layouts.app')

@section('title', __('Admin Panel') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-bold text-purple-200">
                সেন্ট্রাল অ্যাডমিন কন্ট্রোল প্যানেল
            </span>
            <h1 class="text-2xl sm:text-3xl font-black font-bangla">
                {{ app()->getLocale() === 'bn' ? 'কৃষিসেবা প্রশাসনিক ড্যাশবোর্ড' : 'KrishiSheba Central Administration' }}
            </h1>
            <p class="text-xs text-purple-200 font-bangla">
                প্ল্যাটফর্ম অ্যানালিটিক্স, ফসল মডারেশন কিউ, এবং সার-বীজ উপকরণ ব্যবস্থাপনা
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.crops.moderation') }}" class="px-5 py-3 rounded-2xl bg-amber-400 text-purple-950 font-bold text-xs shadow-md font-bangla">
                <i class="fa-solid fa-list-check mr-1.5"></i> ফসল মডারেশন ({{ $stats['pending_crops'] }})
            </a>
            <a href="{{ route('admin.supplies.create') }}" class="px-5 py-3 rounded-2xl bg-white/20 hover:bg-white/30 text-white font-bold text-xs shadow-md font-bangla">
                <i class="fa-solid fa-plus mr-1.5"></i> নতুন উপকরণ যোগ
            </a>
        </div>
    </div>

    <!-- Analytics Cards Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <!-- Total Farmers -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">নিবন্ধিত কৃষক</span>
            <strong class="text-2xl font-black text-brand-700 mt-2 block">{{ $stats['total_farmers'] }}</strong>
            <span class="text-[10px] text-slate-400 block mt-1">যাচাইকৃত কৃষক সদস্য</span>
        </div>

        <!-- Pending Moderation -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">অনুমোদন অপেক্ষমাণ ফসল</span>
            <strong class="text-2xl font-black text-amber-600 mt-2 block">{{ $stats['pending_crops'] }}</strong>
            <span class="text-[10px] text-slate-400 block mt-1">মডারেশন প্রয়োজন</span>
        </div>

        <!-- Consultation Pass Revenue -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">পরামর্শ পাস আয় (১০০৳)</span>
            <strong class="text-2xl font-black text-emerald-600 mt-2 block">৳{{ number_format($stats['consultation_revenue'], 0) }}</strong>
            <span class="text-[10px] text-slate-400 block mt-1">৭ দিনের সাবস্ক্রিপশন ফি</span>
        </div>

        <!-- Marketplace Orders Revenue -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">মোট বাজার লেনদেন</span>
            <strong class="text-2xl font-black text-purple-700 mt-2 block">৳{{ number_format($stats['total_order_revenue'], 0) }}</strong>
            <span class="text-[10px] text-slate-400 block mt-1">{{ $stats['total_orders'] }} টি অর্ডার থেকে প্রাপ্ত</span>
        </div>
    </div>

    <!-- Admin Navigation Shortcuts -->
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.crops.moderation') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 hover:border-brand-400 text-slate-800 font-bold text-xs shadow-sm transition flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-wheat-awn text-amber-600"></i>
            <span>ফসল মডারেশন কিউ</span>
        </a>
        <a href="{{ route('admin.supplies') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 hover:border-brand-400 text-slate-800 font-bold text-xs shadow-sm transition flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-boxes-stacked text-brand-600"></i>
            <span>কৃষি উপকরণ রেজিস্ট্রি</span>
        </a>
        <a href="{{ route('admin.payments') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 hover:border-brand-400 text-slate-800 font-bold text-xs shadow-sm transition flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-money-check-dollar text-emerald-600"></i>
            <span>পেমেন্ট ও TrxID লগ</span>
        </a>
        <a href="{{ route('admin.users') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 hover:border-brand-400 text-slate-800 font-bold text-xs shadow-sm transition flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-users text-blue-600"></i>
            <span>ব্যবহারকারী তালিকা</span>
        </a>
    </div>

    <!-- Pending Crops Approval Queue (Core CSE412 Requirement) -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900 font-bangla">অনুমোদন অপেক্ষমাণ ফসল তালিকা (Pending Moderation)</h3>
                <p class="text-xs text-slate-400 font-bangla">কৃষকদের তালিকাভুক্ত ফসল যাচাই করে বাজারে প্রকাশ বা প্রত্যাখ্যান করুন</p>
            </div>
            <a href="{{ route('admin.crops.moderation') }}" class="text-xs font-bold text-purple-700 hover:underline font-bangla">সব দেখুন &rarr;</a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($pendingCropsList as $crop)
                <div class="py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-14 h-14 rounded-2xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                            @if($crop->image_url)
                                <img src="{{ $crop->image_url }}" alt="{{ $crop->name_en }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full gradient-green flex items-center justify-center text-white">
                                    <i class="fa-solid fa-seedling"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-brand-700 bg-brand-50 px-2 py-0.5 rounded font-bangla">
                                {{ $crop->category ? $crop->category->name_bn : 'সাধারণ' }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900 mt-1 font-bangla">{{ $crop->name_bn }} ({{ $crop->name_en }})</h4>
                            <p class="text-xs text-slate-500 font-bangla">
                                কৃষক: <strong>{{ $crop->farmer->name }}</strong> ({{ $crop->district }}) • দর: <strong>৳{{ $crop->price }}/{{ $crop->unit }}</strong> • মজুদ: {{ $crop->stock }} {{ $crop->unit }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <!-- 1-Click Approve -->
                        <form method="POST" action="{{ route('admin.crops.approve', $crop->id) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl gradient-green text-white font-bold text-xs shadow-sm hover:shadow transition flex items-center gap-1 font-bangla">
                                <i class="fa-solid fa-check"></i> অনুমোদন করুন
                            </button>
                        </form>

                        <!-- Reject Modal Button -->
                        <form method="POST" action="{{ route('admin.crops.reject', $crop->id) }}" onsubmit="return prompt('প্রত্যাখ্যানের কারণ লিখুন:') ? true : false">
                            @csrf
                            <input type="hidden" name="admin_notes" value="মানের ঘাটতি বা সঠিক তথ্যের অভাব">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 font-bold text-xs transition font-bangla">
                                প্রত্যাখ্যান
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-8 text-center italic font-bangla">বর্তমানে অনুমোদনের অপেক্ষায় কোনো ফসল নেই।</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
