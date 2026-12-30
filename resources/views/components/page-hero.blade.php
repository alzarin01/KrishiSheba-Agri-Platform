@props(['scene', 'title', 'subtitle' => null, 'note' => null, 'focus' => '50% 60%', 'scan' => false])
{{-- Photo band at the top of a page. The slot holds the page's main action or filter. --}}
<section class="hero page-hero font-bangla">
    <img src="{{ \App\Support\StockPhoto::scene($scene) }}" alt="" class="absolute inset-0 -z-10 w-full h-full object-cover" style="object-position: {{ $focus }}">
    <div class="hero-shade"></div>
    @if($scan)<span class="scan-line" aria-hidden="true"></span>@endif
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-24 sm:pt-12 sm:pb-28 flex flex-col md:flex-row justify-between md:items-end gap-6">
        <div class="max-w-2xl">
            @if($note)<p class="text-[#ffe08a] font-semibold mb-2">{{ $note }}</p>@endif
            <h1 class="text-3xl sm:text-5xl font-bold leading-tight [text-wrap:balance]">{{ $title }}</h1>
            @if($subtitle)<p class="mt-3 text-brand-50 sm:text-lg leading-relaxed">{{ $subtitle }}</p>@endif
        </div>
        @if($slot->isNotEmpty())<div class="shrink-0 max-w-full">{{ $slot }}</div>@endif
    </div>
    <canvas class="paddy-canvas !h-24" data-paddy data-tone="dark" aria-hidden="true"></canvas>
</section>
