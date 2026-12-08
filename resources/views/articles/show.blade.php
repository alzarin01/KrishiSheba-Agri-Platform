@extends('layouts.app')

@section('title', (app()->getLocale() === 'bn' ? $article->title_bn : $article->title_en) . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm space-y-6">
        
        <!-- Header -->
        <div class="space-y-3 pb-6 border-b border-slate-100">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full">
                {{ $article->category }}
            </span>
            <h1 class="text-2xl sm:text-4xl font-black text-slate-900 font-bangla leading-tight">
                {{ app()->getLocale() === 'bn' ? $article->title_bn : $article->title_en }}
            </h1>
            <p class="text-xs text-slate-400">English Title: {{ $article->title_en }}</p>

            <div class="flex items-center justify-between text-xs text-slate-500 pt-2">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-xs">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <div>
                        <strong class="text-slate-900 block">{{ $article->author->name }}</strong>
                        <span class="text-[10px] text-slate-400">{{ $article->author->expert_title ?? 'Agricultural Expert' }} • {{ $article->author->expert_organization ?? 'KrishiSheba Network' }}</span>
                    </div>
                </div>
                <span><i class="fa-solid fa-eye mr-1"></i> {{ $article->views_count }} {{ __('Views') }}</span>
            </div>
        </div>

        <!-- Summary Callout -->
        <div class="p-4 rounded-2xl bg-slate-50 border-l-4 border-brand-600 text-xs sm:text-sm text-slate-700 italic font-bangla">
            {{ $article->summary }}
        </div>

        <!-- Content Body -->
        <div class="prose max-w-none text-sm sm:text-base text-slate-700 leading-relaxed font-bangla space-y-4 whitespace-pre-line">
            {{ $article->content }}
        </div>

        <!-- Download Guide Button if attachment exists -->
        @if($article->guide_file)
            <div class="pt-6 border-t border-slate-100">
                <a href="{{ route('articles.download', $article->id) }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl gradient-green text-white font-bold text-xs shadow-md">
                    <i class="fa-solid fa-file-arrow-down text-sm"></i>
                    <span>{{ __('Download Guide') }} (PDF/DOC)</span>
                </a>
            </div>
        @endif

        <div class="pt-6 border-t border-slate-100 flex justify-between items-center text-xs">
            <a href="{{ route('articles.index') }}" class="font-bold text-brand-700 hover:underline">
                &larr; {{ __('Knowledge Hub') }}
            </a>
            <span class="text-slate-400">প্রকাশিত: {{ $article->created_at->format('d M, Y') }}</span>
        </div>
    </div>
</div>
@endsection
