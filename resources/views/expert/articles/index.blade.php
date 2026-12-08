@extends('layouts.app')

@section('title', 'আমার গবেষণামূলক নিবন্ধসমূহ - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 font-bangla">আমার গবেষণামূলক নিবন্ধসমূহ</h1>
            <p class="text-xs text-slate-500 font-bangla">কৃষকদের সচেতনতা ও আধুনিক কৃষি কৌশল সম্পর্কে আপনার প্রকাশিত নির্দেশিকাসমূহ</p>
        </div>
        <a href="{{ route('expert.articles.create') }}" class="px-5 py-3 rounded-2xl text-white font-bold text-xs gradient-green shadow-md shadow-brand-600/20 flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-plus"></i>
            <span>নতুন নিবন্ধ লিখুন</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($articles as $art)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-2 py-0.5 rounded">
                        {{ $art->category }}
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-2 font-bangla line-clamp-2">
                        {{ app()->getLocale() === 'bn' ? $art->title_bn : $art->title_en }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">
                        {{ $art->summary }}
                    </p>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                    <span><i class="fa-solid fa-eye mr-1"></i> {{ $art->views_count }} বার পড়া হয়েছে</span>
                    <a href="{{ route('articles.show', $art->id) }}" class="font-bold text-brand-700 hover:underline">
                        দেখুন &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-3xl border border-slate-200">
                <i class="fa-solid fa-pen-nib text-5xl text-slate-300 mb-3"></i>
                <p class="text-slate-500 font-bangla">আপনি এখনো কোনো নিবন্ধ প্রকাশ করেননি।</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $articles->links() }}
    </div>
</div>
@endsection
