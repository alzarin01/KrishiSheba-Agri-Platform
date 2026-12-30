@props(['title', 'subtitle' => null, 'href' => null, 'link' => null])
<div class="flex justify-between items-center gap-4 pb-4 border-b-2 border-dashed border-brand-700/25 font-bangla">
    <div>
        <h2 class="text-xl font-bold text-slate-900">{{ $title }}</h2>
        @if($subtitle)<p class="text-sm text-slate-600 mt-0.5">{{ $subtitle }}</p>@endif
    </div>
    @if($href)<a href="{{ $href }}" class="text-sm font-bold text-brand-800 hover:underline whitespace-nowrap">{{ $link ?? __('সব দেখুন') }} <i class="fa-solid fa-arrow-right text-xs"></i></a>@endif
</div>
