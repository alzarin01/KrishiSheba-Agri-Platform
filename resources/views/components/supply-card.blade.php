@props(['supply'])
@php $name = app()->getLocale() === 'bn' ? $supply->name_bn : $supply->name_en; @endphp
<article {{ $attributes->merge(['class' => 'crop-card glass font-bangla']) }}>
    <a href="{{ route('supplies.show', $supply->id) }}" class="crop-photo" tabindex="-1" aria-hidden="true">
        <img src="{{ $supply->photo_url }}" alt="" loading="lazy">
        <span class="absolute z-10 bottom-3 left-4 text-white text-sm font-semibold">{{ __($supply->category) }}</span>
    </a>
    <div class="price-tag">
        <strong class="block text-lg font-black">৳{{ number_format($supply->price, 0) }}</strong>
        <span class="text-[11px] font-semibold">/ {{ __($supply->unit) }}</span>
    </div>
    <div class="p-5 pt-6 flex-1 flex flex-col">
        <h3 class="text-lg font-bold leading-snug text-slate-900 line-clamp-2 min-h-[3.1rem]"><a href="{{ route('supplies.show', $supply->id) }}" class="hover:text-brand-700 transition">{{ $name }}</a></h3>
        <p class="text-xs text-slate-600 mt-2 line-clamp-2 leading-relaxed">{{ $supply->description }}</p>
        <div class="mt-auto pt-4 flex items-center justify-between gap-3">
            <span class="text-sm text-slate-600">{{ __('মজুদ') }}<strong class="block text-slate-900">{{ $supply->stock + 0 }} {{ __($supply->unit) }}</strong></span>
            <form method="POST" action="{{ route('cart.add') }}" data-cart-form>
                @csrf
                <input type="hidden" name="item_type" value="supply">
                <input type="hidden" name="supply_id" value="{{ $supply->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="gradient-green text-white px-4 py-2.5 rounded-xl font-bold text-sm whitespace-nowrap"><i class="fa-solid fa-basket-shopping mr-1"></i> {{ __('Add to Cart') }}</button>
            </form>
        </div>
    </div>
</article>
