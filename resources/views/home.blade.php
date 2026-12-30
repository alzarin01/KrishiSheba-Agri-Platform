@extends('layouts.app')

@section('title', __('Home') . ' - KrishiSheba')
@section('body_class', 'home')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/home.js') }}?v={{ filemtime(public_path('js/home.js')) }}"></script>
@endpush

@php
    use App\Support\StockPhoto;
    $bn = app()->getLocale() === 'bn';
    $flash = session()->hasAny(['success', 'error', 'warning', 'info']) || $errors->any();
    $headline = $bn ? 'কৃষকের হাসি, আমাদের প্রাপ্তি' : 'Buy it from the farmer who grew it';
    $lead = $featuredCrops->first();
    $others = $featuredCrops->slice(1);
    // The market photo fills whatever is left of the last row
    $gap = $lead ? (4 - $others->count() % 4) % 4 : 0;
    if ($others->count() < 4) $gap = min($gap, 2);

    $scenes = [
        ['harvest', $bn ? 'ধান কাটা' : 'Rice harvest'], ['jute-cart', $bn ? 'পাট বোঝাই' : 'Loading jute'],
        ['transplanting', $bn ? 'চারা রোপণ' : 'Transplanting'], ['drying-rice', $bn ? 'ধান শুকানো' : 'Drying rice'],
    ];
    // The prices at the three stops are the ones in the project proposal: 20, 50 and 70
    $stops = [
        ['brinjal-pickers', $bn ? 'কৃষকের খেত' : 'The farm', 20, $bn ? 'কৃষক পান' : 'the farmer gets', '82% 50%'],
        ['arat', $bn ? 'আড়ত' : 'The arat', 50, $bn ? 'আড়তদার বেচেন' : 'the aratdar sells at', '46% 50%'],
        ['bazar', $bn ? 'বাজার' : 'The bazaar', 70, $bn ? 'ক্রেতা দেন' : 'the buyer pays', '36% 50%'],
    ];
    $num = fn ($n) => $bn ? strtr($n, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']) : $n;
@endphp

@section('content')
<section class="hero {{ $flash ? '' : '-mt-20 pt-20' }}" data-hero>
    <div class="hero-photo">
        @foreach($scenes as [$scene])
            <span class="{{ $loop->first ? 'is-on' : '' }}" style="background-image: url('{{ StockPhoto::scene($scene) }}')"></span>
        @endforeach
    </div>
    <div class="hero-shade"></div>
    <svg class="birds" viewBox="0 0 150 70" aria-hidden="true">
        <path d="M10 30q9-12 16 0q8-12 17 0"/><path d="M52 14q8-10 14 0q7-10 15 0"/><path d="M62 44q7-9 13 0q6-9 13 0"/><path d="M98 28q7-9 12 0q6-9 13 0"/><path d="M118 52q5-7 10 0q5-7 10 0"/>
    </svg>

    <div class="wrap hero-grid">
        <div>
            <h1 aria-label="{{ $headline }}">@foreach(explode(' ', $headline) as $word)<span class="word" aria-hidden="true" style="--w:{{ $loop->index }}"><i>{{ $word }}</i></span> @endforeach</h1>
            <p class="hero-sub">{{ $bn ? 'সরাসরি কিনুন, লাভবান হোন' : 'Rice, vegetables and fruit, listed by growers at their own price.' }}</p>
            <p class="hero-body">
                {{ $bn
                    ? 'আড়তদার ও বেপারীর শোষণ বন্ধ করে প্রান্তিক কৃষকের কাছ থেকে সরাসরি ফসল কিনুন। ফসলের রোগ নির্ণয়ে মাত্র ১০০ টাকায় পান অভিজ্ঞ কৃষিবিদদের ৭ দিনের সরাসরি পরামর্শ সেবা।'
                    : 'Your order goes straight to the farm, with no aratdar or bepari taking a cut on the way. Farmers with a sick crop can question our agronomists for seven days, for ৳100.' }}
            </p>
            <div class="hero-go">
                <a href="{{ route('marketplace.index') }}" class="btn-mustard">{{ __('Marketplace') }}</a>
                <a href="{{ route('ai.scanner') }}" class="btn-glass">{{ __('AI Diagnosis') }}</a>
                @auth
                    @if(auth()->user()->isFarmer())
                        <a href="{{ route('farmer.consultation.pass') }}" class="btn-glass">{{ __('Consultation Pass') }}</a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="btn-glass">{{ __('Register') }}</a>
                @endauth
            </div>
        </div>
        <div class="thumbs" role="group" aria-label="{{ $bn ? 'ছবি বেছে নিন' : 'Choose a photo' }}">
            @foreach($scenes as [$scene, $label])
                <button type="button" data-scene="{{ $loop->index }}" class="{{ $loop->first ? 'is-on' : '' }}"><img src="{{ StockPhoto::scene($scene) }}" alt=""><span>{{ $label }}</span></button>
            @endforeach
        </div>
    </div>
    <canvas class="paddy-canvas" data-paddy data-tone="dark" aria-hidden="true"></canvas>
</section>

@if($marketPrices->isNotEmpty())
<a href="{{ route('market.prices') }}" class="ribbon block" aria-label="{{ __('আজকের হাটের দর') }}">
    <div class="ribbon-track">
        @for($i = 0; $i < 4; $i++)
            <div class="flex" @if($i) aria-hidden="true" @endif>
                @foreach($marketPrices as $mp)
                    <span class="flex items-center gap-3 px-7 py-3 whitespace-nowrap">
                        <img src="{{ StockPhoto::crop("{$mp->crop_name_en} {$mp->crop_name_bn}") }}" alt="" class="w-10 h-10 rounded-full object-cover border-2 border-[#f7c325]">
                        <span class="font-semibold">{{ $bn ? $mp->crop_name_bn : $mp->crop_name_en }}</span>
                        <strong class="text-[#ffd75a] text-lg">৳{{ number_format($mp->retail_price, 0) }}<span class="text-xs font-medium text-brand-100">/{{ __($mp->unit) }}</span></strong>
                        <i class="fa-solid {{ ['up' => 'fa-arrow-trend-up text-[#ffb199]', 'down' => 'fa-arrow-trend-down text-[#b6f07a]'][$mp->trend] ?? 'fa-minus text-brand-200' }}"></i>
                    </span>
                @endforeach
            </div>
        @endfor
    </div>
</a>
@endif

<!-- Crops -->
<section class="wrap pt-20 pb-24">
    <div class="head" data-in>
        <h2>{{ $bn ? __('Active Crops') : 'On sale now' }}</h2>
        <p>{{ $bn
            ? 'সরাসরি কৃষকের খামার থেকে সংগৃহীত তাজা ফলন, প্রশাসক কর্তৃক অনুমোদিত'
            : trans_choice(':count farmer|:count farmers', $stats['selling_farmers']) . ', ' . trans_choice(':count crop|:count crops', $stats['total_crops']) . '. An admin checks each listing before it appears here.' }}</p>
        <a href="{{ route('marketplace.index') }}" class="go">{{ $bn ? 'সকল ফসল দেখুন' : 'See all crops' }}</a>
    </div>

    @if($lead)
        <div class="crop-stall">
            @foreach($featuredCrops as $crop)
                <div class="slot {{ $loop->first ? 'is-lead' : '' }}" data-in style="--d:{{ $loop->index % 4 }}"><x-stall-crop :crop="$crop" :lead="$loop->first" /></div>
            @endforeach
            @if($gap)
                <a href="{{ route('marketplace.index') }}" data-in class="stall-photo {{ $others->count() % 2 ? '' : 'col-span-2' }} {{ ['', 'lg:col-span-1', 'lg:col-span-2', 'lg:col-span-3'][$gap] }}">
                    <img src="{{ StockPhoto::scene('seller') }}" alt="" loading="lazy">
                    <span>{{ $bn ? 'সব ফসল এক হাটে' : 'Browse the whole market' }}</span>
                </a>
            @endif
        </div>
    @else
        <p class="py-12 text-lg">{{ __('কোনো ফসল পাওয়া যায়নি।') }}</p>
    @endif

    <nav class="kinds" aria-label="{{ __('Category') }}">
        @foreach($categories as $cat)
            <a href="{{ route('marketplace.index', ['category' => $cat->id]) }}" data-in style="--d:{{ $loop->index }}">
                <img src="{{ StockPhoto::crop(null, $cat->slug) }}" alt="" loading="lazy">
                <span><strong>{{ $bn ? $cat->name_bn : $cat->name_en }}</strong>@if($cat->products_count)<small>{{ $bn ? "{$cat->products_count} টি ফসল" : trans_choice(':count crop|:count crops', $cat->products_count) }}</small>@endif</span>
            </a>
        @endforeach
    </nav>
</section>

<!-- One kilo on its way to the buyer. The whole scene fits on one screen; home.js drives the truck. -->
<section class="haul" data-journey data-mode="road">
    <div class="haul-top">
        <div>
            <h2>{{ $bn ? 'মধ্যস্বত্বভোগী নির্মূল ও সরাসরি কৃষি বাণিজ্য' : 'How ৳20 on the farm becomes ৳70 in the bazaar' }}</h2>
            <p>{{ $bn ? 'প্রচলিত বাজারে আড়তদার ৬০% লাভ নিয়ে যায়। কৃষিসেবা সরাসরি সংযোগ ঘটায়।' : 'Example prices for one kilo as it passes from hand to hand.' }}</p>
        </div>
        <div class="routes" role="group" aria-label="{{ $bn ? 'পথ বেছে নিন' : 'Choose a route' }}">
            <button type="button" data-route="road" aria-pressed="true">{{ $bn ? 'আড়তের পথ' : 'Through the arat' }}</button>
            <button type="button" data-route="river" aria-pressed="false">{{ $bn ? 'কৃষিসেবার পথ' : 'Through KrishiSheba' }}</button>
        </div>
    </div>

    <div class="stage-view">
        <div class="stage-track">
            <div class="places">
                @foreach($stops as [$photo, $place, $price, $who, $at])
                    <div class="place" data-stop="{{ $loop->index }}">
                        <img src="{{ StockPhoto::scene($photo) }}" alt="" loading="lazy" style="object-position: {{ $at }}">
                        <div class="tagline"><b>{{ $place }}</b><strong data-price="{{ $price }}">৳{{ $num((string) $price) }}</strong><span>{{ $who }}</span></div>
                    </div>
                @endforeach
            </div>
            <div class="asphalt"></div>
            <div class="truck"><i></i><img src="{{ StockPhoto::scene('truck') }}" alt="{{ $bn ? 'বস্তা বোঝাই ট্রাক' : 'A painted truck loaded with sacks' }}"></div>
        </div>
        <div class="river">
            <img src="{{ StockPhoto::scene('boat') }}" alt="{{ $bn ? 'ফল বোঝাই নৌকা নদী বেয়ে যাচ্ছে' : 'A boat full of fruit on a river in Barishal' }}" loading="lazy">
            <div class="river-text">
                <strong>{{ $bn ? 'মাঝপথে কেউ দাম বাড়ায় না' : 'Nobody raises the price on the way' }}</strong>
                <p>{{ $bn ? 'দাম ঠিক করেন কৃষক নিজে, ক্রেতা অর্ডার দেন সরাসরি তাঁর কাছে। ডেলিভারি চার্জ আলাদা, প্রতি অর্ডারে ৳৬০।' : 'The farmer sets it and the buyer orders from the farmer. Delivery is separate, ৳60 per order.' }}</p>
                <a href="{{ route('marketplace.index') }}" class="btn-mustard">{{ __('Marketplace') }}</a>
            </div>
        </div>
    </div>
</section>

<!-- The scanner, shown with the answer our own model gave for this very photo -->
<section class="scan-band">
    <figure>
        <img src="{{ StockPhoto::scene('blight') }}" alt="{{ $bn ? 'নাবি ধসা রোগে আক্রান্ত আলু পাতা' : 'Potato leaf with a grey-brown patch of late blight' }}" loading="lazy">
        <span class="scan-line" aria-hidden="true"></span>
        <figcaption>{{ $bn ? 'ছবি' : 'Photo' }}: Howard F. Schwartz, Colorado State University</figcaption>
    </figure>
    <div class="scan-note" data-in>
        <h2>{{ $bn ? __('AI Crop Disease Diagnosis') : 'AI leaf scanner' }}</h2>
        <p class="mt-4 text-lg text-brand-50">{{ $bn
            ? 'রোগাক্রান্ত ফসলের পাতার ছবি আপলোড করলেই কৃত্রিম বুদ্ধিমত্তা মুহূর্তেই রোগ শনাক্ত করবে (যেমন: আলুর লেট ব্লাইট, ধানের ব্লাস্ট) এবং জৈব ও রাসায়নিক সমাধান দেবে।'
            : 'Upload a photo of a sick leaf. The scanner names the likely disease, says how sure it is, and lists organic and chemical treatment.' }}</p>
        <dl>
            <dt>{{ $bn ? 'এই ছবিতে স্ক্যানারের উত্তর' : 'What it said about this leaf' }}</dt>
            <dd class="text-2xl font-bold">{{ $bn ? 'আলুর নাবি ধসা রোগ (লেট ব্লাইট)' : 'Potato: late blight' }}</dd>
            <dd>{{ $bn ? '৫৪% নিশ্চিত' : '54% sure' }}</dd>
            <dd class="mt-3">{{ $bn ? 'ভেজা আবহাওয়ায় ছড়ানোর আগেই আক্রান্ত পাতা সরিয়ে ফেলুন। জমিতে পানি জমতে দেবেন না।' : 'Remove the affected leaves early, before the disease spreads in damp weather. Keep the field drained.' }}</dd>
        </dl>
        <a href="{{ route('ai.scanner') }}" class="btn-mustard">{{ $bn ? __('Analyze Disease') : 'Scan a leaf' }}</a>
    </div>
</section>

<!-- A week with an expert: the plant grows a day at a time -->
<section class="week-band" data-in>
    <div class="week-photo" style="background-image: url('{{ StockPhoto::scene('farmers') }}')"></div>
    <div class="wrap">
        <div class="week-text">
            <h2>{{ __('Consultation Pass') }}</h2>
            <p>{{ $bn
                ? 'বিকাশ বা নগদে মাত্র ১০০ টাকায় ৭ দিনের আনলিমিটেড পরামর্শ পাস আনলক করুন। সরাসরি বিশেষজ্ঞদের সাথে কিউঅ্যান্ডএ এবং লাইভ চ্যাট করুন।'
                : 'Pay ৳100 by bKash or Nagad and ask as many questions as you like for a week. Send photos of the crop, or chat with the expert directly.' }}</p>
            <a href="{{ route('farmer.consultation.pass') }}" class="btn-leaf">{{ $bn ? __('Unlock Pass') : 'Get the 7-day pass' }}</a>
        </div>
    </div>
    <ol class="days" aria-hidden="true">
        @foreach(['sprout', 'sprout', 'young', 'young', 'young', 'ripe', 'ripe'] as $stage)
            <li style="--d:{{ $loop->index }}; --size:{{ [.42, .62, .62, .78, .92, .92, 1.08][$loop->index] }}"><x-growth :stage="$stage" /><span>{{ $num((string) $loop->iteration) }}</span></li>
        @endforeach
    </ol>
</section>

<!-- Market rates -->
<section class="wrap rates" data-in>
    <figure><img src="{{ StockPhoto::scene('market') }}" alt="" loading="lazy"></figure>
    <div>
        <h2>{{ $bn ? __('Daily Wholesale & Retail Tracker') : 'Wholesale and retail rates' }}</h2>
        <table class="khata">
            <thead><tr><th>{{ $bn ? 'ফসল' : 'Crop' }}</th><th>{{ $bn ? __('Wholesale') : 'Wholesale' }}</th><th>{{ $bn ? __('Retail') : 'Retail' }}</th></tr></thead>
            <tbody>
                @foreach($marketPrices->take(5) as $mp)
                    <tr>
                        <td><strong>{{ $bn ? $mp->crop_name_bn : $mp->crop_name_en }}</strong><span>{{ $bn ? $mp->market_name_bn : $mp->market_name_en }}</span></td>
                        <td>৳{{ number_format($mp->wholesale_price, 0) }}</td>
                        <td>৳{{ number_format($mp->retail_price, 0) }}<small>/{{ __($mp->unit) }}</small></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="flex flex-wrap justify-between items-baseline gap-x-6 gap-y-1 mt-4">
            @if($marketPrices->isNotEmpty())<p>{{ $bn ? 'সর্বশেষ হালনাগাদ' : 'Last updated' }}: {{ $marketPrices->max('price_date')->locale($bn ? 'bn' : 'en')->translatedFormat('j F Y') }}</p>@endif
            <a href="{{ route('market.prices') }}" class="go">{{ $bn ? __('Market Prices') : 'All market prices' }}</a>
        </div>
    </div>
</section>

<!-- Supplies and articles -->
<section class="wrap pt-6 pb-16 grid lg:grid-cols-12 gap-x-10 gap-y-14">
    <div class="lg:col-span-5 flex flex-col">
        <div class="head" data-in>
            <h2>{{ __('Supplies') }}</h2>
            <a href="{{ route('supplies.index') }}" class="go ml-auto">{{ $bn ? 'সব উপকরণ' : 'All supplies' }}</a>
        </div>
        <div class="glass rounded-3xl p-3 flex-1 flex flex-col divide-y divide-brand-700/20">
            @foreach($featuredSupplies as $sup)
                <a href="{{ route('supplies.show', $sup->id) }}" class="supply">
                    <img src="{{ $sup->photo_url }}" alt="" loading="lazy">
                    <span class="flex-1 min-w-0"><strong>{{ $bn ? $sup->name_bn : $sup->name_en }}</strong><small>{{ $bn ? "{$sup->stock} " . __($sup->unit) . ' ' . __('Stock') : $sup->stock . ' ' . Str::plural($sup->unit, $sup->stock) . ' in stock' }}</small></span>
                    <span class="whitespace-nowrap"><b>৳{{ number_format($sup->price, 0) }}</b><small>/{{ __($sup->unit) }}</small></span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-7">
        <div class="head" data-in>
            <h2>{{ __('Knowledge Hub') }}</h2>
            <a href="{{ route('articles.index') }}" class="go ml-auto">{{ $bn ? 'সব নিবন্ধ' : 'All articles' }}</a>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            @foreach($latestArticles as $art)
                <a href="{{ route('articles.show', $art->id) }}" class="photo-tile story {{ $loop->first ? 'sm:col-span-2 h-72' : 'h-60' }}" data-in style="--d:{{ $loop->index }}">
                    <img src="{{ ['pest_control' => StockPhoto::scene('leaf')][$art->category] ?? StockPhoto::article($art->category) }}" alt="" loading="lazy">
                    <span class="absolute inset-x-6 bottom-5">
                        <span class="font-semibold text-[#ffe08a]">{{ __($art->category) }}</span>
                        <strong class="block leading-snug {{ $loop->first ? 'text-2xl' : 'text-lg' }}">{{ $bn ? $art->title_bn : $art->title_en }}</strong>
                        <span class="block mt-1 text-sm">{{ $art->author->name }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
