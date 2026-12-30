@extends('layouts.app')

@section('title', __('Weather') . ' - KrishiSheba')

@section('content')
@php
    $lang = app()->getLocale() === 'bn' ? 'bn' : 'en';
    $icon = $weather['icon'] ?? 'fa-cloud';
    $sky = preg_match('/rain|showers|bolt/', $icon) ? 'is-rain' : ($icon === 'fa-sun' ? 'is-clear' : 'is-cloud');
@endphp
<div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 font-bangla">
    <section class="sky {{ $sky }} !rounded-[2rem] p-6 sm:p-10 pb-32 sm:pb-36">
        @if($sky !== 'is-rain')<span class="sun !top-60 sm:!top-24 sm:!w-52 sm:!h-52"></span>@else<span class="rain"></span>@endif
        <span class="cloud"></span><span class="cloud two"></span>

        <div class="flex flex-col lg:flex-row justify-between gap-6">
            <div>
                <h1 class="text-3xl sm:text-4xl font-bold">{{ __('District Weather Forecast') }}</h1>
                <p class="mt-1.5">{{ $lang === 'bn' ? 'বাংলাদেশের জেলাভিত্তিক কৃষি আবহাওয়া পূর্বাভাস ও বিশেষ সতর্কতা' : 'District-wise agricultural weather forecasts and field advisory' }}</p>
            </div>
            <form method="GET" action="{{ route('weather') }}" class="flex items-center gap-2 self-start">
                <label for="district" class="sr-only">{{ __('Select District') }}</label>
                <select id="district" name="district" onchange="this.form.submit()" class="px-4 rounded-2xl border font-bold text-slate-900 w-48"><x-district-options :selected="$selectedDistrict" /></select>
                <button type="submit" class="btn-mustard px-5 h-[2.9rem] rounded-2xl font-bold">{{ __('দেখুন') }}</button>
            </form>
        </div>

        @if($weather)
            <div class="mt-10 flex flex-wrap items-end gap-x-14 gap-y-6">
                <div>
                    <p class="text-lg font-semibold"><i class="fa-solid fa-location-dot mr-1"></i>{{ $lang === 'bn' ? $districts[$selectedDistrict]['bn'] : $selectedDistrict }}</p>
                    <strong class="block mt-2 text-7xl sm:text-8xl font-extrabold leading-none">{{ $weather['temp'] }}°C</strong>
                    <p class="mt-3 text-2xl font-bold"><i class="fa-solid {{ $icon }} mr-2"></i>{{ $weather["condition_{$lang}"] }}</p>
                </div>
                <dl class="flex gap-6 sm:gap-12">
                    @foreach([['fa-droplet', 'আর্দ্রতা', $weather['humidity'] . '%'], ['fa-cloud-rain', 'বৃষ্টির সম্ভাবনা', $weather['rain_chance'] . '%'], ['fa-wind', 'বাতাস', $weather['wind'] . ' km/h']] as [$i, $label, $value])
                        <div class="flex flex-col justify-between"><dt class="text-sm sm:text-base"><i class="fa-solid {{ $i }} mr-1"></i>{{ __($label) }}</dt><dd class="text-2xl sm:text-3xl font-bold whitespace-nowrap">{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </div>
        @else
            <p class="mt-10 text-lg">{{ __('আবহাওয়ার তথ্য এখন পাওয়া যাচ্ছে না। কিছুক্ষণ পর আবার দেখুন।') }}</p>
        @endif
        <canvas class="paddy-canvas !h-28 sm:!h-32" data-paddy data-tone="dark" aria-hidden="true"></canvas>
    </section>

    @if($weather)
        <div class="space-y-3"><x-weather-alerts :alerts="$weather['alerts']" /></div>

        <section class="glass rounded-3xl p-6 flex items-start gap-5 reveal">
            <span class="w-14 h-14 shrink-0"><x-growth stage="sprout" class="w-full h-full" /></span>
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ __('Agricultural Advisory') }}</h2>
                <p class="mt-1 text-slate-700 leading-relaxed">{{ $weather['advice'][$lang] }}</p>
            </div>
        </section>

        <section>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-5">{{ __('৭ দিনের পূর্বাভাস') }}</h2>
            @php
                $low = min(array_column($weather['days'], 'min')); $high = max(array_column($weather['days'], 'max')); $span = max(1, $high - $low);
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4">
                @foreach($weather['days'] as $day)
                    <div class="glass rounded-3xl p-4 text-center reveal" style="--d:{{ $loop->index }}">
                        <strong class="block text-slate-900">{{ $loop->first ? __('আজ') : \Carbon\Carbon::parse($day['date'])->locale($lang)->isoFormat('ddd, D MMM') }}</strong>
                        <i class="fa-solid {{ $day['icon'] }} text-4xl my-3 {{ preg_match('/rain|showers|bolt/', $day['icon']) ? 'text-blue-600' : 'text-amber-500' }}"></i>
                        <p class="text-sm text-slate-700">{{ $day["condition_{$lang}"] }}</p>
                        {{-- Where this day sits between the week's coldest and warmest --}}
                        <div class="mt-3 mx-auto w-2.5 h-24 rounded-full bg-brand-900/15 relative" aria-hidden="true">
                            <span class="absolute inset-x-0 rounded-full bg-gradient-to-b from-[#e8792b] to-[#4a9cb2]" style="top:{{ round(($high - $day['max']) / $span * 100) }}%;bottom:{{ round(($day['min'] - $low) / $span * 100) }}%"></span>
                        </div>
                        <p class="mt-3 text-lg font-extrabold text-slate-900">{{ $day['max'] }}° <span class="font-medium text-slate-600">/ {{ $day['min'] }}°</span></p>
                        <p class="text-xs text-slate-700"><i class="fa-solid fa-cloud-rain text-blue-600"></i> {{ $day['rain_chance'] }}% • {{ $day['rain_mm'] }} mm</p>
                    </div>
                @endforeach
            </div>
            <p class="text-center text-sm text-slate-700 mt-6">{{ __('সর্বশেষ আপডেট') }}: {{ $weather['updated_at'] }} • {{ __('তথ্যসূত্র') }}: <a href="https://open-meteo.com/" class="underline" rel="noopener" target="_blank">Open-Meteo</a></p>
        </section>
    @endif
</div>
@endsection
