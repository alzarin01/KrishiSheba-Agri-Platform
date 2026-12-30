@props(['scene', 'title', 'subtitle' => null, 'note' => null, 'focus' => '60% 60%'])
{{-- Greeting banner of a dashboard --}}
<section {{ $attributes->merge(['class' => 'hero kantha rounded-[2rem] shadow-2xl shadow-brand-950/40 reveal font-bangla']) }}>
    <img src="{{ \App\Support\StockPhoto::scene($scene) }}" alt="" class="absolute inset-0 -z-10 w-full h-full object-cover" style="object-position: {{ $focus }}">
    <div class="absolute inset-0 -z-10 bg-[linear-gradient(95deg,rgba(9,38,12,.90),rgba(14,56,18,.62)_48%,rgba(14,56,18,.12))]"></div>
    <div class="p-7 sm:p-10 pb-24 sm:pb-28 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
        <div>
            @if($note)<p class="text-[#ffe08a] font-semibold">{{ $note }}</p>@endif
            <h1 class="mt-2 text-3xl sm:text-5xl font-bold leading-tight">{{ $title }}</h1>
            @if($subtitle)<p class="mt-3 text-brand-50 max-w-lg">{{ $subtitle }}</p>@endif
        </div>
        @if($slot->isNotEmpty())<div class="shrink-0 max-w-full">{{ $slot }}</div>@endif
    </div>
    <canvas class="paddy-canvas !h-28" data-paddy data-tone="dark" aria-hidden="true"></canvas>
</section>
