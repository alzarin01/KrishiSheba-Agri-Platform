@extends('layouts.app')

@section('title', __('Knowledge Hub') . ' - KrishiSheba')

@section('content')
<div class="py-8 bg-brand-50/50 border-b border-brand-100 mb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 font-bangla">{{ __('Knowledge Hub') }}</h1>
                <p class="text-xs sm:text-sm text-slate-600 font-bangla">
                    {{ app()->getLocale() === 'bn' ? 'দেশের শীর্ষ কৃষিবিদ ও বিজ্ঞানীদের গবেষণামূলক চাষাবাদ পরামর্শ ও নির্দেশিকা' : 'Research articles and downloadable crop guidelines by certified agronomists' }}
                </p>
            </div>
            @auth
                @if(auth()->user()->isExpert())
                    <a href="{{ route('expert.articles.create') }}" class="px-4 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm flex items-center gap-1.5 font-bangla">
                        <i class="fa-solid fa-plus"></i> {{ __('Publish Article') }}
                    </a>
                @endif
            @endauth
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($articles as $article)
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl transition group flex flex-col justify-between">
                <div>
                    <div class="h-44 bg-gradient-to-r from-brand-900 to-emerald-900 p-6 flex flex-col justify-between text-white relative">
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-white/20 backdrop-blur-md px-2.5 py-1 rounded-full w-max">
                            {{ $article->category }}
                        </span>
                        <div class="flex items-center gap-2 text-xs text-brand-200">
                            <i class="fa-solid fa-user-doctor"></i>
                            <span>{{ $article->author->name }}</span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-brand-700 transition font-bangla line-clamp-2 leading-snug">
                            <a href="{{ route('articles.show', $article->id) }}">
                                {{ app()->getLocale() === 'bn' ? $article->title_bn : $article->title_en }}
                            </a>
                        </h3>
                        <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">
                            {{ $article->summary }}
                        </p>
                    </div>
                </div>

                <div class="p-6 pt-0 border-t border-slate-100 flex items-center justify-between mt-3 text-xs text-slate-400">
                    <span><i class="fa-solid fa-eye mr-1"></i> {{ $article->views_count }} {{ __('Views') }}</span>
                    <a href="{{ route('articles.show', $article->id) }}" class="font-bold text-brand-700 hover:underline flex items-center gap-1">
                        <span>{{ __('Read More') }}</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-3xl border border-slate-200">
                <i class="fa-solid fa-book-open text-5xl text-slate-300 mb-3"></i>
                <p class="text-slate-500 font-bangla">এখনো কোনো নিবন্ধ প্রকাশিত হয়নি।</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
</div>
@endsection
