@props(['crop', 'lead' => false])
{{-- A crop on the homepage: its photo fills the card and the details sit on frosted glass over it.
     Keeps .crop-card, .crop-photo and data-cart-form, which krishi.js uses. --}}
@php $bn = app()->getLocale() === 'bn'; $name = $bn ? $crop->name_bn : $crop->name_en; @endphp
<article class="crop-card stall {{ $lead ? 'is-lead' : '' }}">
    <a href="{{ route('marketplace.show', $crop->id) }}" class="crop-photo" tabindex="-1" aria-hidden="true">
        <img src="{{ $crop->photo_url }}" alt="" @unless($lead) loading="lazy" @endunless>
        @unless($crop->image_url)<span>{{ __('প্রতীকী ছবি') }}</span>@endunless
    </a>
    <div class="price-tag"><strong>৳{{ number_format($crop->price, 0) }}</strong><span>/ {{ __($crop->unit) }}</span></div>
    <div class="frost">
        <h3><a href="{{ route('marketplace.show', $crop->id) }}">{{ $name }}</a></h3>
        <p>{{ $crop->farmer->name }}, {{ $bn ? (config("districts.{$crop->district}.bn") ?? $crop->district) : $crop->district }}</p>
        <form method="POST" action="{{ route('cart.add') }}" data-cart-form>
            @csrf
            <input type="hidden" name="item_type" value="crop">
            <input type="hidden" name="product_id" value="{{ $crop->id }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" aria-label="{{ __('Add to Cart') }}: {{ $name }}">{{ __('Add to Cart') }}</button>
        </form>
    </div>
</article>
