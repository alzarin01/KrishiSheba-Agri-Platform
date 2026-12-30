@props(['crop', 'showStock' => false])
@php $bn = app()->getLocale() === 'bn'; $name = $bn ? $crop->name_bn : $crop->name_en; @endphp
<article {{ $attributes->merge(['class' => 'crop-card glass font-bangla']) }}>
    <a href="{{ route('marketplace.show', $crop->id) }}" class="crop-photo" tabindex="-1" aria-hidden="true">
        <img src="{{ $crop->photo_url }}" alt="" loading="lazy">
        <span class="absolute z-10 bottom-3 left-4 text-white text-sm font-semibold"><i class="fa-solid fa-location-dot text-[#f7c325] mr-1"></i>{{ $bn ? (config("districts.{$crop->district}.bn") ?? $crop->district) : $crop->district }}</span>
    </a>
    <div class="price-tag">
        <strong class="block text-lg font-black">৳{{ number_format($crop->price, 0) }}</strong>
        <span class="text-[11px] font-semibold">/ {{ __($crop->unit) }}</span>
    </div>

    <div class="p-5 pt-4 flex-1 flex flex-col">
        <p class="text-xs font-semibold text-brand-700 pr-20">{{ $crop->category ? ($bn ? $crop->category->name_bn : $crop->category->name_en) : __('General') }}</p>
        <h3 class="mt-1 text-lg font-bold leading-snug text-slate-900 line-clamp-2 min-h-[3.1rem]">
            <a href="{{ route('marketplace.show', $crop->id) }}" class="hover:text-brand-700 transition">{{ $name }}</a>
        </h3>
        <p class="text-sm text-slate-600 mt-1 truncate"><i class="fa-solid fa-wheat-awn text-[#c98a06] mr-1"></i>{{ $crop->farmer->name }}</p>
        @if($showStock)
            <p class="text-sm text-slate-600 mt-1">{{ __('Stock') }}: <strong class="text-slate-800">{{ $crop->stock + 0 }} {{ __($crop->unit) }}</strong></p>
        @endif
        <p class="text-xs text-slate-500 mt-2 line-clamp-2 leading-relaxed">{{ $crop->description }}</p>

        <div class="mt-auto pt-4 flex items-center justify-between gap-3">
            <span class="text-xs text-slate-600">
                <i class="fa-solid fa-check-double text-brand-600"></i> {{ __('Approved') }}
                @unless($crop->image_url)<span class="block text-[11px] text-slate-500">{{ __('প্রতীকী ছবি') }}</span>@endunless
            </span>
            <form method="POST" action="{{ route('cart.add') }}" data-cart-form>
                @csrf
                <input type="hidden" name="item_type" value="crop">
                <input type="hidden" name="product_id" value="{{ $crop->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="gradient-green text-white px-4 py-2.5 rounded-xl font-bold text-sm whitespace-nowrap">
                    <i class="fa-solid fa-basket-shopping mr-1"></i> {{ __('Add to Cart') }}
                </button>
            </form>
        </div>
    </div>
</article>
