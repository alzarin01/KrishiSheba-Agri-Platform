@extends('layouts.app')

@section('title', __('Weather') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-8">
        <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
            Open-Source Weather Intelligence
        </span>
        <h1 class="text-3xl font-black text-slate-900 mt-2 font-bangla">{{ __('District Weather Forecast') }}</h1>
        <p class="text-xs sm:text-sm text-slate-600 font-bangla">
            {{ app()->getLocale() === 'bn' ? 'বাংলাদেশের জেলাভিত্তিক কৃষি আবহাওয়া পূর্বাভাস ও বিশেষ সতর্কতা' : 'District-wise agricultural weather forecasts and field advisory' }}
        </p>
    </div>

    <!-- District Selection Bar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm mb-8">
        <form method="GET" action="{{ route('weather') }}" class="flex flex-col sm:flex-row items-center gap-4 justify-between">
            <div class="flex items-center gap-2 text-sm font-bold text-slate-700 font-bangla">
                <i class="fa-solid fa-location-dot text-brand-600"></i>
                <span>{{ __('Select District') }}:</span>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <select name="district" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-brand-500">
                    @foreach($districts as $key => $d)
                        <option value="{{ $key }}" {{ $selectedDistrict === $key ? 'selected' : '' }}>
                            {{ $key }} ({{ $d['condition_bn'] }})
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm">
                    {{ __('Action') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Main Live Weather Display Card -->
    <div class="bg-gradient-to-br from-brand-900 via-brand-800 to-emerald-900 rounded-3xl p-8 sm:p-10 text-white shadow-xl relative overflow-hidden mb-8">
        <div class="absolute -right-8 -top-8 text-white/5 text-9xl">
            <i class="fa-solid {{ $weatherData['icon'] }}"></i>
        </div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
            <div class="space-y-2">
                <span class="bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-brand-100 flex items-center gap-1.5 w-max">
                    <i class="fa-solid fa-map-pin text-brand-300"></i> {{ $selectedDistrict }}, Bangladesh
                </span>
                <div class="flex items-baseline gap-4 pt-2">
                    <span class="text-6xl sm:text-7xl font-black tracking-tight">{{ $weatherData['temp'] }}°C</span>
                    <div class="text-brand-100 font-bangla">
                        <p class="text-xl font-bold">{{ app()->getLocale() === 'bn' ? $weatherData['condition_bn'] : $weatherData['condition_en'] }}</p>
                        <p class="text-xs text-brand-200">আর্দ্রতা: {{ $weatherData['humidity'] }}%</p>
                    </div>
                </div>
            </div>

            <!-- Parameters Grid -->
            <div class="grid grid-cols-3 gap-3 w-full md:w-auto">
                <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 text-center">
                    <i class="fa-solid fa-droplet text-brand-300 text-lg mb-1"></i>
                    <span class="text-[10px] text-brand-200 block uppercase font-bold">{{ __('Humidity') }}</span>
                    <strong class="text-sm font-bold">{{ $weatherData['humidity'] }}%</strong>
                </div>

                <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 text-center">
                    <i class="fa-solid fa-cloud-rain text-brand-300 text-lg mb-1"></i>
                    <span class="text-[10px] text-brand-200 block uppercase font-bold">{{ __('Rainfall Probability') }}</span>
                    <strong class="text-sm font-bold">{{ $weatherData['rainfall'] }}</strong>
                </div>

                <div class="p-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/10 text-center">
                    <i class="fa-solid fa-wind text-brand-300 text-lg mb-1"></i>
                    <span class="text-[10px] text-brand-200 block uppercase font-bold">বাতাস</span>
                    <strong class="text-sm font-bold">{{ $weatherData['wind'] }}</strong>
                </div>
            </div>
        </div>

        <!-- Agricultural Advisory Callout -->
        <div class="relative z-10 mt-8 pt-6 border-t border-white/15">
            <div class="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-brand-400/30 flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-amber-400 text-brand-950 flex items-center justify-center font-bold shrink-0">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <strong class="text-xs uppercase tracking-wider text-amber-300 block mb-1 font-bangla">
                        {{ __('Agricultural Advisory') }} ({{ $selectedDistrict }})
                    </strong>
                    <p class="text-xs text-brand-50 leading-relaxed font-bangla">
                        {{ app()->getLocale() === 'bn' ? $weatherData['advisory_bn'] : $weatherData['advisory_en'] }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
