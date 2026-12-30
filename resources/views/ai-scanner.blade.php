@extends('layouts.app')

@section('title', __('AI Crop Disease Diagnosis') . ' - KrishiSheba')

@section('content')
@php use App\Support\StockPhoto; $bn = app()->getLocale() === 'bn'; $online = \App\Services\LeafDoctor::onlineEnabled(); @endphp
<x-page-hero scene="leaf" focus="50% 50%" scan :title="__('AI Crop Disease Diagnosis')"
    :subtitle="$online ? __('যেকোনো ফসলের পাতা, ফল বা ডালের কাছ থেকে তোলা ছবি দিন। কী রোগ হয়েছে আর কী করতে হবে জেনে নিন।') : __('১৩টি ফসলের পাতার কাছ থেকে তোলা ছবি দিন। কী রোগ হয়েছে আর কী করতে হবে জেনে নিন।')" />

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 -mt-12 relative z-10 font-bangla">
    <!-- Result -->
    @if($result = session('scanResult'))
        @php
            $meta = session('scanMeta', []);
            $isUncertain = $meta['is_uncertain'] ?? false;
            $isHealthy = !$isUncertain && ($meta['is_healthy'] ?? false);
            $isOnline = $result->engine === 'online';
            $cnn = $meta['cnn'] ?? null;
            $tone = $isUncertain ? ['bg-amber-100 text-amber-900', 'fa-circle-question', 'নিশ্চিত হওয়া যায়নি'] : ($isHealthy ? ['bg-emerald-100 text-emerald-900', 'fa-circle-check', 'গাছটি সুস্থ মনে হচ্ছে'] : ['bg-red-100 text-red-900', 'fa-virus', 'রোগ বা সমস্যা পাওয়া গেছে']);
            $certainty = ['high' => 'বেশি', 'medium' => 'মাঝারি', 'low' => 'কম'][$result->certainty] ?? null;
            $cause = ['fungus' => 'ছত্রাক', 'bacteria' => 'ব্যাকটেরিয়া', 'virus' => 'ভাইরাস', 'pest' => 'পোকামাকড়', 'deficiency' => 'পুষ্টির ঘাটতি', 'environment' => 'আবহাওয়া বা পরিবেশ'][$meta['cause'] ?? ''] ?? null;
        @endphp
        <section id="result" class="glass rounded-[2rem] overflow-hidden mb-8 reveal">
            @if($meta['online_busy'] ?? false)
                <p class="bg-amber-100 text-amber-950 px-6 sm:px-8 py-4 font-semibold"><i class="fa-solid fa-hourglass-half mr-1.5"></i>{{ __('অনলাইন এআই এখন ব্যস্ত, তাই নিচের উত্তরটা শুধু আমাদের CNN মডেলের। কয়েক মিনিট পরে ছবিটা আবার দিলে দুটোর মতই দেখতে পাবেন।') }}</p>
            @endif
            <div class="grid md:grid-cols-12">
                <div class="md:col-span-5 relative min-h-[18rem] bg-brand-950">
                    <img src="{{ asset('storage/' . $result->image_path) }}" alt="{{ __('আপনার দেওয়া ছবি') }}" class="absolute inset-0 w-full h-full object-cover">
                </div>
                <div class="md:col-span-7 p-6 sm:p-8">
                    <p class="inline-block rounded-xl px-3.5 py-1.5 font-bold {{ $tone[0] }}"><i class="fa-solid {{ $tone[1] }} mr-1.5"></i>{{ __($tone[2]) }}</p>
                    <h2 class="mt-4 text-3xl sm:text-4xl font-bold leading-tight text-slate-900">{{ $bn ? $result->disease_name_bn : $result->disease_name_en }}</h2>
                    @if($bn)<p class="mt-1 text-sm text-slate-600">{{ $result->disease_name_en }}</p>@endif
                    <dl class="mt-5 flex flex-wrap gap-x-8 gap-y-3 border-y-2 border-dashed border-brand-700/25 py-4">
                        <div><dt class="text-sm text-slate-600">{{ __('ফসল') }}</dt><dd class="font-bold text-slate-900">{{ __($result->crop_type) }}</dd></div>
                        @if($cause)<div><dt class="text-sm text-slate-600">{{ __('কারণ') }}</dt><dd class="font-bold text-slate-900">{{ __($cause) }}</dd></div>@endif
                        <div><dt class="text-sm text-slate-600">{{ __('নিশ্চয়তা') }}</dt><dd class="font-bold text-slate-900">{{ $isOnline ? __($certainty) : $result->confidence . '%' }}</dd></div>
                    </dl>
                    <h3 class="mt-5 font-bold text-slate-900">{{ __('Symptoms') }}</h3>
                    <p class="mt-1 text-slate-700 leading-relaxed">{{ $result->symptoms }}</p>
                    @if(!empty($meta['alternatives']))
                        <p class="mt-4 text-slate-700"><strong>{{ __('এগুলোও হতে পারে') }}:</strong> {{ implode(', ', $meta['alternatives']) }}</p>
                    @endif
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4 p-6 sm:p-8 pt-6">
                <div class="rounded-3xl bg-white/70 p-6">
                    <h3 class="text-lg font-bold text-brand-800"><i class="fa-solid fa-leaf mr-1.5"></i>{{ __('জৈব সমাধান') }}</h3>
                    <p class="mt-2 text-slate-800 leading-relaxed">{{ $result->treatment_organic }}</p>
                </div>
                <div class="rounded-3xl bg-white/70 p-6">
                    <h3 class="text-lg font-bold text-blue-800"><i class="fa-solid fa-flask-vial mr-1.5"></i>{{ __('ছত্রাকনাশক / বালাইনাশক') }}</h3>
                    <p class="mt-2 text-slate-800 leading-relaxed">{{ $result->treatment_chemical }}</p>
                </div>
            </div>

            @if($cnn)
                <details class="mx-6 sm:mx-8 mb-6 rounded-3xl bg-white/50 p-5" @unless($isOnline) open @endunless>
                    <summary class="cursor-pointer font-bold text-slate-900">{{ __('আমাদের CNN মডেল কী বলছে') }}:
                        <span class="font-medium text-slate-700">{{ $cnn['is_uncertain'] ? __('সম্ভবত') . ' ' : '' }}{{ $cnn[$bn ? 'disease_name_bn' : 'disease_name_en'] }} ({{ $cnn['confidence'] }}%)</span></summary>
                    <div class="mt-4 space-y-3 max-w-xl">
                        @foreach(array_filter($cnn['top_predictions'] ?? [], fn ($c) => $c['confidence'] >= 0.01) as $cand)
                            <div class="text-sm">
                                <div class="flex justify-between gap-4 text-slate-800"><span>{{ $cand[$bn ? 'name_bn' : 'name_en'] }}</span><strong>{{ $cand['confidence'] }}%</strong></div>
                                <div class="mt-1 h-2 rounded-full bg-brand-900/15 overflow-hidden"><div class="gradient-green h-full rounded-full grow-bar" style="width: {{ min(100, max(1, $cand['confidence'])) }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-4 text-sm text-slate-600">{{ __('এই CNN-এর ভিত্তি Plant Phenomics জার্নালে প্রকাশিত মডেল। ১৩টি ফসলের মাঠে তোলা ছবি দিয়ে আমরা একে শিখিয়েছি।') }} <a href="{{ route('photo.credits') }}#ai" class="underline underline-offset-2">{{ __('বিস্তারিত') }}</a></p>
                </details>
            @endif

            <div class="gradient-green text-white p-6 sm:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="font-semibold">{{ __('এআই ভুল করতে পারে। ওষুধ দেওয়ার আগে কৃষি বিশেষজ্ঞের সাথে মিলিয়ে নিন।') }}</p>
                <a href="{{ route('farmer.advice') }}" class="btn-mustard px-6 py-3 rounded-2xl font-bold whitespace-nowrap">{{ __('বিশেষজ্ঞকে প্রশ্ন করুন') }} <i class="fa-solid fa-arrow-right text-sm ml-1"></i></a>
            </div>
        </section>
    @endif

    <form method="POST" action="{{ route('ai.scan.process') }}" enctype="multipart/form-data" class="glass rounded-[2rem] p-6 sm:p-10 mb-8"
          x-data="{ previewUrl: null, busy: false, drag: false, show(f) { this.previewUrl = f ? URL.createObjectURL(f) : null } }" @submit="busy = true" @pageshow.window="busy = false">
        @csrf
        <fieldset>
            <legend class="font-bold text-lg text-slate-900 mb-3">{{ __('১. কোন ফসল? (জানা থাকলে বেছে দিন, ফল আরও ভালো হবে)') }}</legend>
            <div class="grid grid-cols-3 sm:grid-cols-5 gap-3">
                @foreach([
                    ['auto', 'এআই নিজে চিনবে', StockPhoto::scene('leaf-dark')],
                    ['rice', 'ধান', StockPhoto::crop('paddy')],
                    ['potato', 'আলু', StockPhoto::crop('potato')],
                    ['tomato', 'টমেটো', StockPhoto::crop('tomato')],
                    ['brinjal', 'বেগুন', StockPhoto::crop('brinjal')],
                    ['chili', 'মরিচ', StockPhoto::crop('chili')],
                    ['maize', 'ভুট্টা', StockPhoto::crop('maize')],
                    ['mango', 'আম', StockPhoto::crop('mango')],
                    ['banana', 'কলা', StockPhoto::crop('banana')],
                    ['papaya', 'পেঁপে', StockPhoto::crop('papaya')],
                    ['cauliflower', 'ফুলকপি', StockPhoto::crop('cauliflower')],
                    ['cucumber', 'শসা', StockPhoto::crop('cucumber')],
                    ['bitter_gourd', 'করলা', StockPhoto::crop('bitter gourd')],
                    ['bottle_gourd', 'লাউ', StockPhoto::crop('bottle gourd')],
                    ['other', 'অন্য ফসল', StockPhoto::crop(null, 'fresh-vegetables')],
                ] as [$value, $label, $img])
                    <label class="pick h-24 sm:h-28">
                        <input type="radio" name="crop_type" value="{{ $value }}" @checked(old('crop_type', 'auto') === $value) class="sr-only">
                        <img src="{{ $img }}" alt=""><span class="absolute inset-x-3 bottom-2.5 text-sm font-bold leading-tight">{{ __($label) }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <p class="font-bold text-lg text-slate-900 mt-8 mb-3" id="leaf-label">{{ $online ? __('২. আক্রান্ত পাতা, ফল বা ডালের ছবি দিন') : __('২. পাতার ছবি আপলোড করুন') }} *</p>
        <label class="relative block rounded-[1.75rem] border-[3px] border-dashed border-brand-600/50 bg-white/50 hover:bg-white/75 transition cursor-pointer overflow-hidden text-center"
               :class="drag && 'bg-white/90 border-[#f7c325]'" @dragover.prevent="drag = true" @dragleave="drag = false"
               @drop.prevent="drag = false; if ($event.dataTransfer.files.length) { $refs.leaf.files = $event.dataTransfer.files; show($refs.leaf.files[0]) }">
            <input x-ref="leaf" type="file" name="leaf_image" required accept="image/jpeg,image/png,image/jpg,image/webp" aria-labelledby="leaf-label" @change="show($event.target.files[0])" class="absolute inset-0 opacity-0 cursor-pointer">
            <span class="block py-12 px-6" x-show="!previewUrl">
                <i class="fa-solid fa-camera text-5xl text-brand-700 mb-4"></i>
                <span class="block text-lg font-bold text-slate-900">{{ __('কাছ থেকে, আলোতে তোলা একটি ছবি বেছে নিন') }}</span>
                <span class="block text-sm text-slate-600 mt-1">{{ __('JPEG, PNG, WEBP (সর্বোচ্চ ৫ মেগাবাইট)') }}</span>
            </span>
            <span class="block relative isolate" x-show="previewUrl" x-cloak>
                <img :src="previewUrl" alt="" class="w-full max-h-[26rem] object-contain bg-brand-950">
                <span class="scan-line !z-10" x-show="busy"></span>
            </span>
        </label>
        @error('leaf_image') <p class="text-sm text-red-700 mt-2 font-bold">{{ $message }}</p> @enderror

        <button type="submit" :class="busy && 'opacity-80 pointer-events-none'" class="gradient-green mt-6 w-full py-4 rounded-2xl text-white text-lg font-bold shadow-xl shadow-brand-900/30">
            <i class="fa-solid mr-2" :class="busy ? 'fa-spinner fa-spin' : 'fa-leaf'"></i><span x-text="busy ? @js(__('পাতা পরীক্ষা চলছে...')) : @js(__('Analyze Disease'))">{{ __('Analyze Disease') }}</span>
        </button>
    </form>

    @if($online)
        <p class="text-sm text-slate-700 mb-8 px-2"><i class="fa-solid fa-shield-halved text-brand-700 mr-1"></i>{{ __('রোগ চেনার জন্য ছবিটি একটি অনলাইন এআই সেবায় পাঠানো হয়। মানুষের মুখ বা ব্যক্তিগত কিছু আছে এমন ছবি দেবেন না।') }} <a href="{{ route('photo.credits') }}#ai" class="underline underline-offset-2">{{ __('বিস্তারিত') }}</a></p>
    @endif

    @if(isset($recentScans) && $recentScans->isNotEmpty())
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-slate-900 font-bangla">{{ __('সাম্প্রতিক এআই ডায়াগনোসিস ইতিহাস') }}</h3>
            <div class="divide-y divide-slate-100">
                @foreach($recentScans as $scan)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($scan->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($scan->image_path))
                                <img src="{{ asset('storage/' . $scan->image_path) }}" alt="{{ $scan->disease_name_en }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate font-bangla">{{ $bn ? $scan->disease_name_bn : $scan->disease_name_en }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ __($scan->crop_type) }} • {{ $scan->created_at->format('d M, Y h:i A') }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-brand-50 text-brand-800 text-xs font-bold shrink-0">
                            {{ $scan->engine === 'online' ? __(['high' => 'নিশ্চয়তা বেশি', 'medium' => 'নিশ্চয়তা মাঝারি', 'low' => 'নিশ্চয়তা কম'][$scan->certainty] ?? '') : $scan->confidence . '%' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
