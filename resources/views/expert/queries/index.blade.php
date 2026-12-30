@extends('layouts.app')

@section('title', __('কৃষকের প্রশ্নতালিকা') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="blight" focus="50% 50%" :title="__('কৃষকদের প্রশ্নতালিকা')"
    :subtitle="__('ফসলের রোগবালাই ও কীটশত্রু দমনে কৃষকদের পরামর্শ ও প্রেসক্রিপশন প্রদান করুন')" />
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="space-y-4">
        @forelse($queries as $q)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <img src="{{ \App\Support\StockPhoto::crop($q->crop_name) }}" alt="" class="w-24 h-24 rounded-3xl object-cover shrink-0">
                <div class="space-y-1.5 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-brand-800 bg-brand-100 px-2.5 py-0.5 rounded font-bangla">
                            {{ __('ফসল') }}: {{ $q->crop_name }}
                        </span>
                        <span class="text-xs text-slate-400">{{ __('কৃষক') }}: <strong>{{ $q->farmer->name }}</strong> ({{ __($q->farmer->district) }})</span>
                        <span class="text-xs text-slate-400">• {{ $q->created_at->format('d M, Y h:i A') }}</span>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 font-bangla">{{ $q->title }}</h3>
                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $q->description }}</p>

                    @if($q->photo)
                        <span class="text-[10px] text-blue-600 font-bold"><i class="fa-solid fa-image mr-1"></i> {{ __('ছবি সংযুক্ত আছে') }}</span>
                    @endif
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $q->status === 'answered' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $q->status === 'answered' ? __('উত্তর সম্পন্ন') : __('অপেক্ষমাণ') }}
                    </span>
                    <a href="{{ route('expert.queries.show', $q->id) }}" class="px-5 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm font-bangla">
                        {{ $q->status === 'answered' ? __('উত্তর দেখুন / সম্পাদনা') : __('প্রেসক্রিপশন দিন') }}
                    </a>
                </div>
            </div>
        @empty
            <x-empty icon="fa-clipboard-question" :text="__('কোনো প্রশ্ন তালিকাভুক্ত নেই।')" class="glass rounded-3xl" />
        @endforelse
    </div>

    <div>
        {{ $queries->links() }}
    </div>
</div>
@endsection
