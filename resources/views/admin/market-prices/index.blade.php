@extends('layouts.app')

@section('title', __('বাজার দর ব্যবস্থাপনা') . ' - KrishiSheba')

@section('content')
@php
    $presets = $known->map(fn ($p) => $p->only(['crop_name_bn', 'crop_name_en', 'market_name_bn', 'market_name_en', 'district', 'unit', 'wholesale_price', 'retail_price']))->values();
    $input = 'w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500';
    $label = 'block text-xs font-bold text-slate-700 mb-1 font-bangla';
@endphp
<x-page-hero scene="brinjal-pickers" focus="50% 45%" :title="__('বাজার দর ব্যবস্থাপনা')"
    :subtitle="__('প্রতিদিনের দর যোগ করুন। এখান থেকেই বাজার দর পেজের তালিকা ও ট্রেন্ড চার্ট তৈরি হয়।')" />
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <form method="POST" action="{{ route('admin.market-prices.store') }}" x-data="{ presets: @js($presets), fill(i) { const p = this.presets[i]; if (!p) return; for (const k in p) this.$root.elements[k].value = p[k]; } }"
          class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="{{ $label }}" for="preset">{{ __('আগের ফসল ও বাজার থেকে বেছে নিন (ঐচ্ছিক)') }}</label>
            <select id="preset" @change="fill($event.target.value)" class="{{ $input }}">
                <option value="">{{ __('নতুন ফসল বা বাজার') }}</option>
                @foreach($known as $i => $p)
                    <option value="{{ $i }}">{{ $p->crop_name_en }} - {{ $p->market_name_en }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach(['crop_name_bn' => __('ফসলের নাম (বাংলা)'), 'crop_name_en' => __('ফসলের নাম (ইংরেজি)'), 'market_name_bn' => __('বাজারের নাম (বাংলা)'), 'market_name_en' => __('বাজারের নাম (ইংরেজি)')] as $field => $text)
                <div>
                    <label class="{{ $label }}" for="{{ $field }}">{{ $text }} *</label>
                    <input id="{{ $field }}" type="text" name="{{ $field }}" value="{{ old($field) }}" required class="{{ $input }}">
                </div>
            @endforeach
            <div>
                <label class="{{ $label }}" for="district">{{ __('District') }} *</label>
                <select id="district" name="district" required class="{{ $input }}"><x-district-options :selected="old('district')" :placeholder="__('Select District')" /></select>
            </div>
            <div>
                <label class="{{ $label }}" for="unit">{{ __('একক') }} *</label>
                <input id="unit" type="text" name="unit" value="{{ old('unit', 'kg') }}" required class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}" for="wholesale_price">{{ __('Wholesale') }} (৳) *</label>
                <input id="wholesale_price" type="number" step="0.01" min="0.01" name="wholesale_price" value="{{ old('wholesale_price') }}" required class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}" for="retail_price">{{ __('Retail') }} (৳) *</label>
                <input id="retail_price" type="number" step="0.01" min="0.01" name="retail_price" value="{{ old('retail_price') }}" required class="{{ $input }}">
            </div>
            <div>
                <label class="{{ $label }}" for="price_date">{{ __('Date') }} *</label>
                <input id="price_date" type="date" name="price_date" max="{{ now()->toDateString() }}" value="{{ old('price_date', now()->toDateString()) }}" required class="{{ $input }}">
            </div>
        </div>
        <button type="submit" class="px-6 py-3 rounded-xl gradient-green text-white font-bold text-xs font-bangla">{{ __('দর সংরক্ষণ করুন') }}</button>
    </form>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 font-bold font-bangla">
                <tr><th class="py-3 px-5">{{ __('Date') }}</th><th class="py-3 px-5">{{ __('ফসলের নাম') }}</th><th class="py-3 px-5">{{ __('আড়ত / পাইকারি বাজার') }}</th><th class="py-3 px-5 text-right">{{ __('Wholesale') }}</th><th class="py-3 px-5 text-right">{{ __('Retail') }}</th><th class="py-3 px-5"></th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($prices as $p)
                    <tr>
                        <td class="py-3 px-5 whitespace-nowrap">{{ $p->price_date->format('d M, Y') }}</td>
                        <td class="py-3 px-5 font-bold font-bangla">{{ app()->getLocale() === 'bn' ? $p->crop_name_bn : $p->crop_name_en }}</td>
                        <td class="py-3 px-5 font-bangla">{{ app()->getLocale() === 'bn' ? $p->market_name_bn : $p->market_name_en }}</td>
                        <td class="py-3 px-5 text-right">৳{{ number_format($p->wholesale_price, 2) }}</td>
                        <td class="py-3 px-5 text-right">৳{{ number_format($p->retail_price, 2) }}</td>
                        <td class="py-3 px-5 text-right">
                            <form method="POST" action="{{ route('admin.market-prices.delete', $p->id) }}" onsubmit="return confirm(@js(__('এই দরটি মুছে ফেলবেন?')))">
                                @csrf
                                <button type="submit" class="text-red-600 font-bold hover:underline font-bangla">{{ __('মুছুন') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-slate-500 font-bangla">{{ __('কোনো বাজার দর তথ্য পাওয়া যায়নি।') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $prices->links() }}
</div>
@endsection
