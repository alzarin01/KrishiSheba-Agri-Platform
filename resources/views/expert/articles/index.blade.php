@extends('layouts.app')

@section('title', __('আমার গবেষণামূলক নিবন্ধসমূহ') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="paddy-path" focus="50% 60%" :title="__('আমার গবেষণামূলক নিবন্ধসমূহ')"
    :subtitle="__('কৃষকদের সচেতনতা ও আধুনিক কৃষি কৌশল সম্পর্কে আপনার প্রকাশিত নির্দেশিকাসমূহ')">
    <a href="{{ route('expert.articles.create') }}" class="px-5 py-3 rounded-2xl text-white font-bold text-xs gradient-green shadow-md shadow-brand-600/20 flex items-center gap-2 font-bangla">
    <i class="fa-solid fa-plus"></i>
    <span>{{ __('নতুন নিবন্ধ লিখুন') }}</span>
</a>
</x-page-hero>
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($articles as $art)
            <a href="{{ route('articles.show', $art->id) }}" class="photo-tile min-h-[20rem] p-6 flex items-end reveal" style="--d:{{ $loop->index % 3 }}">
                <img src="{{ \App\Support\StockPhoto::article($art->category) }}" alt="" loading="lazy">
                <span class="font-bangla">
                    <span class="text-sm font-semibold text-[#ffe08a]">{{ __($art->category) }}</span>
                    <strong class="block mt-1 text-xl leading-snug">{{ app()->getLocale() === 'bn' ? $art->title_bn : $art->title_en }}</strong>
                    <span class="block mt-2 text-sm text-brand-50 line-clamp-2">{{ $art->summary }}</span>
                    <span class="block mt-3 text-sm text-brand-100"><i class="fa-solid fa-eye mr-1"></i> {{ $art->views_count }} {{ __('বার পড়া হয়েছে') }}</span>
                </span>
            </a>
        @empty
            <x-empty icon="fa-pen-nib" :text="__('আপনি এখনো কোনো নিবন্ধ প্রকাশ করেননি।')" class="col-span-full glass rounded-3xl" />
        @endforelse
    </div>

    <div>
        {{ $articles->links() }}
    </div>
</div>
@endsection
