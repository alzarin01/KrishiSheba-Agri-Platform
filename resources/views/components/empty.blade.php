@props(['icon' => 'fa-seedling', 'text'])
<div {{ $attributes->merge(['class' => 'py-12 px-6 text-center text-slate-700 font-bangla']) }}>
    <i class="fa-solid {{ $icon }} text-5xl text-brand-600 mb-4"></i>
    <p class="text-base">{{ $text }}</p>
    @if($slot->isNotEmpty())<div class="mt-5">{{ $slot }}</div>@endif
</div>
