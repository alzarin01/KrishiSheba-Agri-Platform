@extends('layouts.app')

@section('title', __('ছবির কৃতজ্ঞতা') . ' - KrishiSheba')

@section('content')
@php $credits = json_decode(file_get_contents(resource_path('data/photo-credits.json')), true); @endphp
<div class="py-12 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 font-bangla">
    <h1 class="text-3xl font-black text-slate-900">{{ __('ছবির কৃতজ্ঞতা') }}</h1>
    <p class="mt-2 mb-8 text-slate-700">{{ __('এই ছবিগুলো Wikimedia Commons-এর আলোকচিত্রীদের তোলা, আর দুটো পাতার ছবি গবেষণার ডেটাসেট থেকে নেওয়া। ছবি ছোট করা ও কাটা হয়েছে।') }}</p>
    <ul class="grid sm:grid-cols-2 gap-4">
        @foreach($credits as $c)
            <li class="glass rounded-2xl p-3 flex gap-4 items-center">
                <img src="{{ asset("images/{$c['file']}.webp") }}" alt="" loading="lazy" class="w-20 h-20 rounded-xl object-cover shrink-0">
                <div class="min-w-0 text-sm text-slate-700">
                    <a href="{{ $c['source'] }}" rel="noopener" target="_blank" class="font-bold text-brand-800 underline underline-offset-2 line-clamp-2 break-words">{{ $c['title'] }}</a>
                    <p class="truncate">{{ __('আলোকচিত্রী') }}: {{ $c['author'] ?: '—' }}</p>
                    <p>{{ __('লাইসেন্স') }}: @if($c['license_url'])<a href="{{ $c['license_url'] }}" rel="noopener" target="_blank" class="underline">{{ $c['license'] }}</a>@else{{ $c['license'] }}@endif</p>
                </div>
            </li>
        @endforeach
    </ul>

    <section id="ai" class="mt-14 scroll-mt-28">
        <h2 class="text-2xl font-bold text-slate-900">{{ __('রোগ চেনার এআই') }}</h2>
        <p class="mt-2 text-slate-700 max-w-3xl leading-relaxed">{{ __('পাতা স্ক্যানারে দুটো এআই কাজ করে। একটি আমাদের নিজের সার্ভারে চলা CNN, যার ভিত্তি ও শেখার ছবি নিচের উৎস থেকে নেওয়া। অন্যটি অনলাইন এআই (Google Gemini), যেখানে স্ক্যানের ছবিটি পাঠানো হয়।') }}</p>
        <ul class="mt-6 glass rounded-3xl p-6 divide-y divide-brand-700/15">
            @foreach(json_decode(file_get_contents(resource_path('data/ai-credits.json')), true) as $c)
                <li class="py-3 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-6 text-sm text-slate-700">
                    <span><a href="{{ $c['url'] }}" rel="noopener" target="_blank" class="font-bold text-brand-800 underline underline-offset-2">{{ $c['name'] }}</a><span class="block">{{ $c['by'] }}</span></span>
                    <span class="shrink-0">{{ $c['license'] }}</span>
                </li>
            @endforeach
        </ul>
    </section>
</div>
@endsection
