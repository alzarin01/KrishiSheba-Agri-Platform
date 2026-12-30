@extends('layouts.app')

@section('title', __('Expert Dashboard') . ' - KrishiSheba')

@section('content')
@php $bn = app()->getLocale() === 'bn'; $rating = $expert->rating(); @endphp
<div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7 font-bangla">
    @unless($expert->is_verified)
        <div class="p-5 rounded-2xl bg-amber-100 border border-amber-300 text-amber-900 font-semibold"><i class="fa-solid fa-user-clock mr-1.5"></i> {{ __('প্রশাসক আপনার পরিচয় যাচাই করছেন। যাচাই শেষ হলে কৃষকদের পরামর্শ দেওয়া ও নিবন্ধ প্রকাশ চালু হবে।') }}</div>
    @endunless

    <x-banner scene="transplanting" focus="50% 55%"
        :note="__('কৃষি বিশেষজ্ঞ ড্যাশবোর্ড') . ' • ' . ($expert->expert_organization ?? 'BARI / DAE')"
        :title="$bn ? 'স্বাগতম, ' . $expert->name : 'Welcome, ' . $expert->name"
        :subtitle="($expert->expert_title ?? 'Senior Agronomist') . ' — ' . __('কৃষকদের ফসলের রোগ নির্ণয় ও আধুনিক চাষাবাদ পরামর্শ দিন।')">
        <div class="flex flex-col items-stretch gap-3">
            @if($rating['count'])<p class="glass-dark rounded-2xl px-5 py-3 text-center font-bold"><i class="fa-solid fa-star text-[#ffd75a]"></i> {{ $rating['avg'] }} ({{ $rating['count'] }} {{ __('Reviews') }})</p>@endif
            <a href="{{ route('expert.articles.create') }}" class="btn-mustard text-center px-7 py-4 rounded-2xl font-bold"><i class="fa-solid fa-pen-nib mr-1.5"></i> {{ __('Publish Article') }}</a>
        </div>
    </x-banner>

    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <x-stat stage="sprout" :label="__('অপঠিত লাইভ চ্যাট বার্তা')" :value="$unreadMessagesCount ?? 0" :note="__('সরাসরি চ্যাট খুলুন')" :href="route('expert.chat')" />
        <x-stat stage="young" :label="__('অপেক্ষমাণ প্রশ্নসমূহ')" :value="$pendingQueriesCount" :note="__('কৃষকদের অবিলম্বে প্রেসক্রিপশন প্রয়োজন')" :href="route('expert.queries')" style="--d:1" />
        <x-stat stage="ripe" :label="__('উত্তর দেওয়া সম্পন্ন')" :value="$answeredQueriesCount" :note="__('সফলভাবে সমাধান প্রেরিত')" style="--d:2" />
        <x-stat stage="sheaf" :label="__('প্রকাশিত গবেষণামূলক নিবন্ধ')" :value="$myArticlesCount" :note="__('জ্ঞানভাণ্ডারে কৃষকদের জন্য উন্মুক্ত')" :href="route('expert.articles')" style="--d:3" />
    </section>

    <nav class="grid grid-cols-1 sm:grid-cols-3 auto-rows-[10rem] gap-4 reveal">
        <x-nav-tile :href="route('expert.chat')" scene="village-path" icon="fa-comments" :label="__('লাইভ চ্যাট রুম')" :badge="($unreadMessagesCount ?? 0) ?: null" />
        <x-nav-tile :href="route('expert.queries')" scene="blight" icon="fa-clipboard-question" :label="__('কৃষকের প্রশ্নসমূহ')" :badge="$pendingQueriesCount ?: null" />
        <x-nav-tile :href="route('expert.articles')" scene="paddy-path" icon="fa-newspaper" :label="__('My Articles')" />
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
        <!-- Recent questions -->
        <section class="glass rounded-[2rem] p-6 sm:p-8 reveal">
            <x-panel-head :title="__('কৃষকদের সাম্প্রতিক জিজ্ঞাসাসমূহ')" :href="route('expert.queries')" :link="__('সকল প্রশ্ন দেখুন')" />
            @forelse($recentQueries as $q)
                <a href="{{ route('expert.queries.show', $q->id) }}" class="flex items-start gap-4 py-4 px-2 -mx-2 rounded-2xl hover:bg-white/60 transition">
                    <img src="{{ \App\Support\StockPhoto::crop($q->crop_name) }}" alt="" class="w-16 h-16 rounded-2xl object-cover shrink-0">
                    <span class="flex-1 min-w-0">
                        <strong class="block text-slate-900 leading-snug">{{ $q->title }}</strong>
                        <span class="block text-sm text-slate-700 truncate">{{ $q->description }}</span>
                        <span class="block text-xs text-slate-600 mt-1">{{ $q->crop_name }} • {{ $q->farmer->name }} ({{ __($q->farmer->district) }})</span>
                    </span>
                    <span class="shrink-0 text-xs font-bold {{ $q->status === 'answered' ? 'text-brand-700' : 'text-amber-700' }}">{{ $q->status === 'answered' ? __('উত্তর সম্পন্ন') : __('প্রেসক্রিপশন দিন') }} <i class="fa-solid {{ $q->status === 'answered' ? 'fa-circle-check' : 'fa-arrow-right' }}"></i></span>
                </a>
            @empty
                <x-empty icon="fa-clipboard-question" :text="__('এখনো কোনো প্রশ্ন আসেনি।')" />
            @endforelse
        </section>

        <!-- Recent chat messages -->
        <section class="glass rounded-[2rem] p-6 sm:p-8 reveal" style="--d:1">
            <x-panel-head :title="__('কৃষকদের সরাসরি লাইভ চ্যাট বার্তা')" :href="route('expert.chat')" :link="__('লাইভ চ্যাট রুম')" />
            @forelse($recentChatMessages ?? collect() as $chatMsg)
                @if($sender = $chatMsg->sender)
                    <a href="{{ route('expert.chat', ['farmer_id' => $sender->id]) }}" class="flex items-center gap-4 py-4 px-2 -mx-2 rounded-2xl hover:bg-white/60 transition">
                        <span class="w-14 h-14 rounded-2xl gradient-green text-white grid place-items-center text-xl font-bold shrink-0">{{ mb_substr($sender->name, 0, 1) }}</span>
                        <span class="flex-1 min-w-0">
                            <strong class="text-slate-900">{{ $sender->name }}</strong>
                            @unless($chatMsg->is_read)<span class="ml-1 px-2 py-0.5 rounded-full bg-[#f7c325] text-brand-950 text-xs font-bold">{{ __('নতুন') }}</span>@endunless
                            <span class="block text-sm text-slate-700 truncate">{{ $chatMsg->message ?: '📎' }}</span>
                            <span class="block text-xs text-slate-600">{{ __($sender->district) }} • {{ $chatMsg->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
                        </span>
                        <i class="fa-solid fa-reply text-brand-700"></i>
                    </a>
                @endif
            @empty
                <x-empty icon="fa-comments" :text="__('এখনো কোনো সরাসরি চ্যাট বার্তা আসেনি।')" />
            @endforelse
        </section>
    </div>
</div>
@endsection
