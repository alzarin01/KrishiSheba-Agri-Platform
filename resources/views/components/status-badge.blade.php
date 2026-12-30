@props(['status'])
@php
    $color = match ($status) {
        'paid', 'verified', 'delivered', 'approved' => 'bg-emerald-100 text-emerald-800',
        'rejected', 'failed', 'cancelled', 'refund_due' => 'bg-red-100 text-red-800',
        'confirmed', 'shipped' => 'bg-blue-100 text-blue-800',
        default => 'bg-amber-100 text-amber-800',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold {$color}"]) }}>{{ __($status) }}</span>
