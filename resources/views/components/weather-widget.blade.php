@props(['weather', 'district'])
@php
    $lang = app()->getLocale() === 'bn' ? 'bn' : 'en';
    $icon = $weather['icon'] ?? 'fa-cloud';
    $sky = match (true) {
        str_contains($icon, 'rain') || str_contains($icon, 'showers') || str_contains($icon, 'bolt') => 'is-rain',
        $icon === 'fa-sun' => 'is-clear',
        default => 'is-cloud',
    };
@endphp
<div {{ $attributes->merge(['class' => "sky {$sky} p-6 sm:p-8 font-bangla"]) }}>
    @if($sky !== 'is-rain')<span class="sun"></span>@else<span class="rain"></span>@endif
    <span class="cloud"></span><span class="cloud two"></span>

    <div class="flex justify-between items-start gap-4">
        <h3 class="text-lg font-bold">{{ __('আবহাওয়া') }}: {{ $lang === 'bn' ? config("districts.{$district}.bn") : $district }}</h3>
        <a href="{{ route('weather', ['district' => $district]) }}" class="btn-glass px-4 py-2 rounded-xl text-sm font-bold whitespace-nowrap">{{ __('৭ দিনের পূর্বাভাস') }} <i class="fa-solid fa-arrow-right text-xs ml-1"></i></a>
    </div>
    @if($weather)
        <div class="mt-4 flex flex-wrap items-end gap-x-10 gap-y-4">
            <div>
                <strong class="block text-6xl font-extrabold leading-none">{{ $weather['temp'] }}°C</strong>
                <span class="block mt-2 text-lg"><i class="fa-solid {{ $icon }} mr-1.5"></i>{{ $weather["condition_{$lang}"] }}</span>
            </div>
            <dl class="flex gap-6 sm:gap-8">
                @foreach([['fa-droplet', 'আর্দ্রতা', $weather['humidity'] . '%'], ['fa-cloud-rain', 'বৃষ্টির সম্ভাবনা', $weather['rain_chance'] . '%'], ['fa-wind', 'বাতাস', $weather['wind'] . ' km/h']] as [$i, $label, $value])
                    <div><dt class="text-sm"><i class="fa-solid {{ $i }} mr-1"></i>{{ __($label) }}</dt><dd class="text-xl font-bold">{{ $value }}</dd></div>
                @endforeach
            </dl>
        </div>
        <div class="mt-5 space-y-3">
            <x-weather-alerts :alerts="$weather['alerts']" />
            <p class="rounded-2xl bg-[#0d2f3f]/60 px-4 py-3 text-sm leading-relaxed"><i class="fa-solid fa-seedling text-[#ffd75a] mr-1.5"></i>{{ $weather['advice'][$lang] }}</p>
        </div>
    @else
        <p class="mt-6 text-sm">{{ __('আবহাওয়ার তথ্য এখন পাওয়া যাচ্ছে না। কিছুক্ষণ পর আবার দেখুন।') }}</p>
    @endif
</div>
