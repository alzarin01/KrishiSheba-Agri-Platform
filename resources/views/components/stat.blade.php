@props(['stage', 'label', 'value', 'note' => null, 'href' => null])
@php $tag = $href ? 'a' : 'div'; @endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'stage glass reveal block font-bangla']) }}>
    <p class="font-semibold text-slate-800 text-sm sm:text-base pr-1">{{ $label }}</p>
    <strong class="block mt-1 text-3xl sm:text-4xl font-extrabold text-brand-800" data-count>{{ $value }}</strong>
    @if($note)<p class="mt-1 text-xs text-slate-600 max-w-[8.5rem]">{{ $note }}</p>@endif
    <x-growth :stage="$stage" />
    <span class="ground"></span>
</{{ $tag }}>
