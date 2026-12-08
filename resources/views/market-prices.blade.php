@extends('layouts.app')

@section('title', __('Daily Wholesale & Retail Tracker') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-200 gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
                Fair Trade Price Transparency
            </span>
            <h1 class="text-3xl font-black text-slate-900 mt-2 font-bangla">{{ __('Daily Wholesale & Retail Tracker') }}</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-bangla">
                {{ app()->getLocale() === 'bn' ? 'দেশের প্রধান কৃষি আড়তগুলোর পাইকারি ও খুচরা বাজার দর — মধ্যস্বত্বভোগীর কারসাজি রোধে' : 'Daily wholesale and retail market rates to ensure fair prices for farmers and buyers' }}
            </p>
        </div>

        <span class="text-xs text-slate-500 bg-white px-3 py-1.5 rounded-full border border-slate-200 shadow-sm font-bangla">
            <i class="fa-solid fa-calendar-check text-brand-600 mr-1"></i> আজকের দর: {{ date('d M, Y') }}
        </span>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm mb-8">
        <form method="GET" action="{{ route('market.prices') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="ফসলের নাম বা আড়ত খুঁজুন..."
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <select name="district" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500">
                    <option value="">{{ __('All Districts') }}</option>
                    @foreach($districts as $d)
                        <option value="{{ $d }}" {{ request('district') === $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm hover:shadow transition">
                    <i class="fa-solid fa-filter mr-1"></i> দর ফিল্টার করুন
                </button>
            </div>
        </form>
    </div>

    <!-- Prices Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">ফসলের নাম</th>
                        <th class="py-4 px-6 font-bangla">আড়ত / পাইকারি বাজার</th>
                        <th class="py-4 px-6 font-bangla">{{ __('District') }}</th>
                        <th class="py-4 px-6 font-bangla text-right">{{ __('Wholesale') }}</th>
                        <th class="py-4 px-6 font-bangla text-right">{{ __('Retail') }}</th>
                        <th class="py-4 px-6 font-bangla text-center">{{ __('Trend') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($marketPrices as $mp)
                        <tr class="hover:bg-brand-50/40 transition">
                            <td class="py-4 px-6 font-bold text-slate-900 font-bangla">
                                {{ $mp->crop_name_bn }}
                                <span class="text-[10px] text-slate-400 block font-normal">{{ $mp->crop_name_en }}</span>
                            </td>
                            <td class="py-4 px-6 font-medium font-bangla">
                                {{ $mp->market_name_bn }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold text-[11px]">
                                    {{ $mp->district }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right font-bold text-brand-700">
                                ৳{{ number_format($mp->wholesale_price, 2) }} <span class="text-[10px] text-slate-400 font-normal">/{{ $mp->unit }}</span>
                            </td>
                            <td class="py-4 px-6 text-right font-black text-slate-900">
                                ৳{{ number_format($mp->retail_price, 2) }} <span class="text-[10px] text-slate-400 font-normal">/{{ $mp->unit }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($mp->trend === 'up')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded-full">
                                        <i class="fa-solid fa-arrow-trend-up"></i> ঊর্ধ্বমুখী
                                    </span>
                                @elseif($mp->trend === 'down')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                                        <i class="fa-solid fa-arrow-trend-down"></i> নিম্নমুখী
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">
                                        <i class="fa-solid fa-minus"></i> স্থিতিশীল
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-400 font-bangla">
                                কোনো বাজার দর তথ্য পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
