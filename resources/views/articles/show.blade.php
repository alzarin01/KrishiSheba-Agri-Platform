@extends('layouts.app')

@section('title', (app()->getLocale() === 'bn' ? $article->title_bn : $article->title_en) . ' - KrishiSheba')

@section('content')
@php $bn = app()->getLocale() === 'bn'; $scene = \App\Support\StockPhoto::article($article->category); @endphp
<x-page-hero :scene="basename($scene, '.webp')" :title="$bn ? $article->title_bn : $article->title_en" :note="__($article->category)" />

<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10 pb-10 font-bangla">
    <div class="glass rounded-[2rem] p-6 sm:p-12">
        <div class="flex flex-wrap justify-between items-center gap-4 pb-6 border-b-2 border-dashed border-brand-700/25">
            <div class="flex items-center gap-4">
                <span class="shrink-0 w-12 h-12 rounded-2xl gradient-green text-white grid place-items-center text-xl"><i class="fa-solid fa-user-doctor"></i></span>
                <div>
                    <strong class="text-slate-900 block text-lg leading-tight">{{ $article->author->name }}</strong>
                    <span class="text-sm text-slate-600">{{ $article->author->expert_title ?? __('Agricultural Expert') }} • {{ $article->author->expert_organization ?? 'KrishiSheba' }}</span>
                </div>
            </div>
            <p class="text-sm text-slate-600 text-right">{{ __('প্রকাশিত') }}: {{ $article->created_at->format('d M, Y') }}<span class="block"><i class="fa-solid fa-eye mr-1"></i> {{ $article->views_count }} {{ __('Views') }}</span></p>
        </div>

        <p class="mt-8 text-lg sm:text-xl font-medium text-brand-900 leading-relaxed">{{ $article->summary }}</p>
        <div class="mt-6 text-base sm:text-lg text-slate-800 leading-[1.9] whitespace-pre-line max-w-[68ch]">{{ $article->content }}</div>

        <div class="mt-10 pt-6 border-t-2 border-dashed border-brand-700/25 flex flex-wrap justify-between items-center gap-4">
            <a href="{{ route('articles.index') }}" class="font-bold text-brand-800 hover:underline"><i class="fa-solid fa-arrow-left text-sm mr-1"></i> {{ __('Knowledge Hub') }}</a>
            @if($article->guide_file)
                <a href="{{ route('articles.download', $article->id) }}" class="gradient-green px-6 py-3 rounded-2xl text-white font-bold"><i class="fa-solid fa-file-arrow-down mr-1.5"></i> {{ __('Download Guide') }} (PDF/DOC)</a>
            @endif
        </div>
    </div>
</article>
@endsection
