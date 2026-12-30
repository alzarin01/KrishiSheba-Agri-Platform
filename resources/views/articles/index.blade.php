@extends('layouts.app')

@section('title', __('Knowledge Hub') . ' - KrishiSheba')

@section('content')
@php $bn = app()->getLocale() === 'bn'; @endphp
<x-page-hero scene="paddy-path" focus="50% 65%" :title="__('Knowledge Hub')"
    :subtitle="$bn ? 'দেশের শীর্ষ কৃষিবিদ ও বিজ্ঞানীদের গবেষণামূলক চাষাবাদ পরামর্শ ও নির্দেশিকা' : 'Research articles and downloadable crop guidelines by certified agronomists'">
    @if(auth()->user()?->isExpert())
        <a href="{{ route('expert.articles.create') }}" class="btn-mustard px-6 py-3.5 rounded-2xl font-bold inline-block"><i class="fa-solid fa-pen-nib mr-1.5"></i> {{ __('Publish Article') }}</a>
    @endif
</x-page-hero>

<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 font-bangla">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($articles as $article)
            <a href="{{ route('articles.show', $article->id) }}" class="photo-tile reveal {{ $loop->first ? 'md:col-span-2 min-h-[26rem]' : 'min-h-[22rem]' }} flex items-end p-7 sm:p-9" style="--d:{{ $loop->index % 3 }}">
                <img src="{{ \App\Support\StockPhoto::article($article->category) }}" alt="" loading="lazy">
                <span class="max-w-2xl">
                    <span class="font-semibold text-[#ffe08a]">{{ __($article->category) }}</span>
                    <strong class="block mt-1.5 leading-snug {{ $loop->first ? 'text-2xl sm:text-4xl' : 'text-xl sm:text-2xl' }}">{{ $bn ? $article->title_bn : $article->title_en }}</strong>
                    <span class="block mt-2 text-brand-50 leading-relaxed line-clamp-2">{{ $article->summary }}</span>
                    <span class="flex flex-wrap items-center gap-x-5 gap-y-1 mt-4 text-sm text-brand-100">
                        <span><i class="fa-solid fa-user-doctor mr-1"></i> {{ $article->author->name }}</span>
                        <span><i class="fa-solid fa-eye mr-1"></i> {{ $article->views_count }} {{ __('Views') }}</span>
                        <span class="font-bold text-[#ffd75a]">{{ __('Read More') }} <i class="fa-solid fa-arrow-right text-xs ml-1"></i></span>
                    </span>
                </span>
            </a>
        @empty
            <x-empty icon="fa-book-open" :text="__('এখনো কোনো নিবন্ধ প্রকাশিত হয়নি।')" class="col-span-full glass rounded-3xl" />
        @endforelse
    </div>
    <div class="mt-8">{{ $articles->links() }}</div>
</div>
@endsection
