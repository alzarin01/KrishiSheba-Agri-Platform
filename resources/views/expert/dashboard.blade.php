@extends('layouts.app')

@section('title', __('Expert Dashboard') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
    
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-bold text-blue-200">
                কৃষি বিশেষজ্ঞ ড্যাশবোর্ড • {{ $expert->expert_organization ?? 'BARI / DAE' }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-black font-bangla">
                {{ app()->getLocale() === 'bn' ? "স্বাগতম, {$expert->name}" : "Welcome, {$expert->name}" }}
            </h1>
            <p class="text-xs text-blue-200 font-bangla">
                {{ $expert->expert_title ?? 'Senior Agronomist' }} — কৃষকদের ফসলের রোগ নির্ণয় ও আধুনিক চাষাবাদ পরামর্শ দিন।
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('expert.chat') }}" class="px-5 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-400 text-white font-bold text-xs shadow-md font-bangla flex items-center gap-1.5">
                <i class="fa-solid fa-comments"></i>
                <span>{{ __('Direct Chat') }}</span>
                @if(($unreadMessagesCount ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full bg-white text-emerald-800 text-[10px] font-black">{{ $unreadMessagesCount }}</span>
                @endif
            </a>
            <a href="{{ route('expert.queries') }}" class="px-5 py-3 rounded-2xl bg-white text-blue-950 font-bold text-xs shadow-md font-bangla">
                <i class="fa-solid fa-clipboard-question mr-1.5"></i> কৃষকের প্রশ্নসমূহ
            </a>
            <a href="{{ route('expert.articles.create') }}" class="px-5 py-3 rounded-2xl bg-blue-600 text-white font-bold text-xs shadow-md font-bangla">
                <i class="fa-solid fa-pen-nib mr-1.5"></i> {{ __('Publish Article') }}
            </a>
        </div>
    </div>

    <!-- Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">অপঠিত লাইভ চ্যাট বার্তা</span>
            <strong class="text-3xl font-black text-indigo-600 mt-2 block">{{ $unreadMessagesCount ?? 0 }}</strong>
            <a href="{{ route('expert.chat') }}" class="text-[11px] font-bold text-indigo-700 hover:underline block mt-1 font-bangla">সরাসরি চ্যাট খুলুন &rarr;</a>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">অপেক্ষমাণ প্রশ্নসমূহ</span>
            <strong class="text-3xl font-black text-amber-600 mt-2 block">{{ $pendingQueriesCount }}</strong>
            <span class="text-[11px] text-slate-400 block mt-1">কৃষকদের অবিলম্বে প্রেসক্রিপশন প্রয়োজন</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">উত্তর দেওয়া সম্পন্ন</span>
            <strong class="text-3xl font-black text-emerald-600 mt-2 block">{{ $answeredQueriesCount }}</strong>
            <span class="text-[11px] text-slate-400 block mt-1">সফলভাবে সমাধান প্রেরিত</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block font-bangla">প্রকাশিত গবেষণামূলক নিবন্ধ</span>
            <strong class="text-3xl font-black text-blue-600 mt-2 block">{{ $myArticlesCount }}</strong>
            <span class="text-[11px] text-slate-400 block mt-1">জ্ঞানভাণ্ডারে কৃষকদের জন্য উন্মুক্ত</span>
        </div>
    </div>

    <!-- Recent Live Chat Messages from Farmers -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900 font-bangla">কৃষকদের সরাসরি লাইভ চ্যাট বার্তা</h3>
                <p class="text-[11px] text-slate-400 font-bangla">কৃষকদের পাঠানো সর্বশেষ বার্তাসমূহ — সরাসরি উত্তর দিতে চ্যাটে প্রবেশ করুন</p>
            </div>
            <a href="{{ route('expert.chat') }}" class="text-xs font-bold text-blue-700 hover:underline font-bangla">লাইভ চ্যাট রুম &rarr;</a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($recentChatMessages ?? collect() as $chatMsg)
                @php $sender = $chatMsg->sender; @endphp
                @if($sender)
                    <div class="py-3.5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-sm shrink-0">
                                {{ substr($sender->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <strong class="text-sm text-slate-900 font-bangla">{{ $sender->name }}</strong>
                                    <span class="text-[11px] text-slate-400">{{ $sender->district }}</span>
                                    @if(!$chatMsg->is_read)
                                        <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold">নতুন</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600 truncate max-w-xl font-bangla">{{ $chatMsg->message ?: '📎 Attachment' }}</p>
                                <span class="text-[10px] text-slate-400">{{ $chatMsg->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <a href="{{ route('expert.chat', ['farmer_id' => $sender->id]) }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm font-bangla shrink-0">
                            <i class="fa-solid fa-reply mr-1"></i> চ্যাটে উত্তর দিন
                        </a>
                    </div>
                @endif
            @empty
                <p class="text-xs text-slate-400 py-6 text-center italic font-bangla">এখনো কোনো সরাসরি চ্যাট বার্তা আসেনি।</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Queries Queue -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
        <div class="flex justify-between items-center pb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900 font-bangla">কৃষকদের সাম্প্রতিক জিজ্ঞাসাসমূহ</h3>
            <a href="{{ route('expert.queries') }}" class="text-xs font-bold text-blue-700 hover:underline font-bangla">সকল প্রশ্ন দেখুন &rarr;</a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($recentQueries as $q)
                <div class="py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-bold uppercase bg-brand-100 text-brand-800 px-2 py-0.5 rounded font-bangla">
                                {{ $q->crop_name }}
                            </span>
                            <span class="text-xs text-slate-400">কৃষক: {{ $q->farmer->name }} ({{ $q->farmer->district }})</span>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900 font-bangla">{{ $q->title }}</h4>
                        <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ $q->description }}</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $q->status === 'answered' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $q->status }}
                        </span>
                        <a href="{{ route('expert.queries.show', $q->id) }}" class="px-4 py-2 rounded-xl gradient-green text-white text-xs font-bold shadow-sm font-bangla">
                            প্রেসক্রিপশন দিন
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-8 text-center italic font-bangla">এখনো কোনো প্রশ্ন আসেনি।</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
