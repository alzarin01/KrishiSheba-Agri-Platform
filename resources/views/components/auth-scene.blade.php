@props(['scene' => 'village-path', 'title', 'subtitle' => null, 'wide' => false, 'focus' => '50% 60%'])
{{-- Sign-in family of pages: a view of the village on one side, the form on the other --}}
<div class="py-10 sm:py-14 px-4 sm:px-6 lg:px-8 mx-auto {{ $wide ? 'max-w-6xl' : 'max-w-5xl' }} font-bangla">
    <div class="glass rounded-[2rem] overflow-hidden grid lg:grid-cols-12 reveal">
        <div class="hero kantha hidden lg:flex flex-col justify-between {{ $wide ? 'lg:col-span-4' : 'lg:col-span-6' }} p-10 min-h-[34rem]">
            <img src="{{ \App\Support\StockPhoto::scene($scene) }}" alt="" class="absolute inset-0 -z-10 w-full h-full object-cover" style="object-position: {{ $focus }}">
            <div class="absolute inset-0 -z-10 bg-[linear-gradient(0deg,rgba(8,36,12,.85),rgba(8,36,12,.25)_60%,rgba(8,36,12,.55))]"></div>
            <x-brand-mark class="w-16 h-16" />
            <p class="relative z-10 pb-24 text-3xl font-bold leading-snug [text-wrap:balance]">{{ __('slogan') }}</p>
            <canvas class="paddy-canvas !h-28" data-paddy data-tone="dark" aria-hidden="true"></canvas>
        </div>
        <div class="p-6 sm:p-10 {{ $wide ? 'lg:col-span-8' : 'lg:col-span-6' }} flex flex-col justify-center">
            <h1 class="text-3xl font-bold text-slate-900">{{ $title }}</h1>
            @if($subtitle)<p class="mt-1.5 mb-7 text-slate-700">{{ $subtitle }}</p>@else<div class="mb-7"></div>@endif
            {{ $slot }}
        </div>
    </div>
</div>
