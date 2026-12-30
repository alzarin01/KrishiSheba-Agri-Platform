@props(['href', 'scene', 'icon', 'label', 'badge' => null])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'photo-tile font-bangla']) }}>
    <img src="{{ \App\Support\StockPhoto::scene($scene) }}" alt="" loading="lazy">
    @if($badge)<span class="absolute top-4 right-4 min-w-[1.9rem] h-[1.9rem] px-2 rounded-full bg-[#f7c325] text-brand-950 font-extrabold text-sm grid place-items-center">{{ $badge }}</span>@endif
    <span class="absolute inset-x-5 bottom-4 font-bold text-lg leading-snug"><i class="fa-solid {{ $icon }} block mb-1.5 text-xl text-[#ffd75a]"></i>{{ $label }}</span>
</a>
