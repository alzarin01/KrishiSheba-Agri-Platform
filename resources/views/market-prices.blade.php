@extends('layouts.app')

@section('title', __('Daily Wholesale & Retail Tracker') . ' - KrishiSheba')

@section('content')
@php
    use App\Support\StockPhoto;
    $bn = app()->getLocale() === 'bn';
    $photo = fn ($row) => StockPhoto::crop("{$row->crop_name_en} {$row->crop_name_bn}");
    $place = fn ($d) => $bn ? config("districts.{$d}.bn", $d) : $d;
@endphp
<x-page-hero scene="brinjal-pickers" focus="50% 45%" :title="__('Daily Wholesale & Retail Tracker')"
    :subtitle="$bn ? 'দেশের প্রধান কৃষি আড়তগুলোর পাইকারি ও খুচরা বাজার দর — মধ্যস্বত্বভোগীর কারসাজি রোধে' : 'Daily wholesale and retail market rates to ensure fair prices for farmers and buyers'"
    :note="__('সর্বশেষ দর') . ': ' . ($latestDate ? \Carbon\Carbon::parse($latestDate)->format('d M, Y') : '-')" />

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 space-y-8 font-bangla">
    <form method="GET" action="{{ route('market.prices') }}" class="glass rounded-[2rem] p-4 sm:p-5 -mt-12 relative z-10 grid grid-cols-1 sm:grid-cols-12 gap-3">
        <div class="relative sm:col-span-6">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-brand-700"></i>
            <input type="text" name="search" value="{{ request('search') }}" aria-label="{{ __('ফসলের নাম বা আড়ত খুঁজুন...') }}" placeholder="{{ __('ফসলের নাম বা আড়ত খুঁজুন...') }}" class="w-full pl-11 pr-4 rounded-2xl border">
        </div>
        <select name="district" aria-label="{{ __('District') }}" class="sm:col-span-3 px-3 rounded-2xl border">
            <option value="">{{ __('All Districts') }}</option>
            @foreach($districts as $d)<option value="{{ $d }}" @selected(request('district') === $d)>{{ $place($d) }}</option>@endforeach
        </select>
        <button type="submit" class="sm:col-span-3 min-h-[2.9rem] rounded-2xl gradient-green text-white font-bold">{{ __('দর ফিল্টার করুন') }}</button>
    </form>

    @if($chartCrop)
        <section class="glass rounded-[2rem] p-5 sm:p-8 reveal">
            <div class="flex items-center gap-4">
                <img src="{{ $photo($chartCrop) }}" alt="" class="w-16 h-16 rounded-2xl object-cover">
                <h2 class="text-2xl font-bold text-slate-900">{{ $bn ? $chartCrop->crop_name_bn : $chartCrop->crop_name_en }}<span class="block text-base font-medium text-slate-700">{{ __('গত ৩০ দিনের দর') }}</span></h2>
            </div>
            <nav class="my-5 flex gap-2.5 overflow-x-auto pb-1 pt-1 [scrollbar-width:none]" aria-label="{{ __('ফসল নির্বাচন') }}">
                @foreach($crops as $c)
                    <a href="{{ route('market.prices', array_filter(['crop' => $c->crop_name_en, 'district' => request('district'), 'search' => request('search')])) }}" @class(['chip', 'is-on' => $c->crop_name_en === $chartCrop->crop_name_en])>
                        <img src="{{ $photo($c) }}" alt=""> {{ $bn ? $c->crop_name_bn : $c->crop_name_en }}
                    </a>
                @endforeach
            </nav>
            <div class="rounded-3xl bg-white/70 p-4 sm:p-6">
            @if($history->count() > 1)
                <x-price-chart :history="$history" />
            @else
                <p class="text-xs text-slate-500 py-8 text-center font-bangla">{{ __('চার্ট দেখানোর মতো যথেষ্ট দিনের দর এখনো নেই।') }}</p>
            @endif
            </div>
        </section>
    @endif

    <!-- Prices by market -->
    <section class="glass rounded-[2rem] overflow-hidden reveal">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr>
                        <th class="py-4 px-6">{{ __('ফসলের নাম') }}</th>
                        <th class="py-4 px-6">{{ __('আড়ত / পাইকারি বাজার') }}</th>
                        <th class="py-4 px-6 text-right">{{ __('Wholesale') }}</th>
                        <th class="py-4 px-6 text-right">{{ __('Retail') }}</th>
                        <th class="py-4 px-6">{{ __('Trend') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-700/15 text-slate-800">
                    @forelse($marketPrices as $mp)
                        <tr>
                            <td class="py-3 px-6">
                                <div class="flex items-center gap-4 min-w-[11rem]">
                                    <img src="{{ $photo($mp) }}" alt="" loading="lazy" class="w-14 h-14 rounded-2xl object-cover shrink-0">
                                    <strong class="text-base text-slate-900">{{ $bn ? $mp->crop_name_bn : $mp->crop_name_en }}</strong>
                                </div>
                            </td>
                            <td class="py-3 px-6">{{ $bn ? $mp->market_name_bn : $mp->market_name_en }}<span class="block text-xs text-slate-600"><i class="fa-solid fa-location-dot mr-1"></i>{{ $place($mp->district) }}</span></td>
                            <td class="py-3 px-6 text-right whitespace-nowrap font-bold">৳{{ number_format($mp->wholesale_price, 2) }}<span class="text-xs font-normal text-slate-600"> /{{ __($mp->unit) }}</span></td>
                            <td class="py-3 px-6 text-right whitespace-nowrap text-lg font-extrabold text-brand-800">৳{{ number_format($mp->retail_price, 2) }}<span class="text-xs font-normal text-slate-600"> /{{ __($mp->unit) }}</span></td>
                            <td class="py-3 px-6 whitespace-nowrap font-bold">
                                @switch($mp->trend)
                                    @case('up') <span class="text-red-700"><i class="fa-solid fa-arrow-trend-up mr-1"></i>{{ __('ঊর্ধ্বমুখী') }}</span> @break
                                    @case('down') <span class="text-brand-700"><i class="fa-solid fa-arrow-trend-down mr-1"></i>{{ __('নিম্নমুখী') }}</span> @break
                                    @default <span class="text-slate-700"><i class="fa-solid fa-minus mr-1"></i>{{ __('স্থিতিশীল') }}</span>
                                @endswitch
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty icon="fa-scale-balanced" :text="__('কোনো বাজার দর তথ্য পাওয়া যায়নি।')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div>{{ $marketPrices->links() }}</div>

    @if($averages->isNotEmpty())
        <section>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-5">{{ __('জেলাভিত্তিক গড় দর') }}</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($averages as $a)
                    <div class="glass rounded-3xl p-4 flex items-center gap-4 reveal" style="--d:{{ $loop->index % 4 }}">
                        <img src="{{ $photo($a) }}" alt="" loading="lazy" class="w-20 h-20 rounded-2xl object-cover shrink-0">
                        <div class="min-w-0">
                            <p class="text-xs text-slate-600">{{ $place($a->district) }}</p>
                            <strong class="block text-slate-900 truncate">{{ $bn ? $a->crop_name_bn : $a->crop_name_en }}</strong>
                            <p class="text-xs text-slate-700">{{ __('গড় পাইকারি') }} <b>৳{{ number_format($a->wholesale, 2) }}</b></p>
                            <p class="text-xs text-slate-700">{{ __('গড় খুচরা') }} <b class="text-brand-800">৳{{ number_format($a->retail, 2) }}</b> /{{ __($a->unit) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
