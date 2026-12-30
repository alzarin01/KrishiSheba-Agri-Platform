@extends('layouts.app')

@section('title', __('নোটিফিকেশন') . ' - KrishiSheba')

@section('content')
@php $lang = app()->getLocale() === 'bn' ? 'bn' : 'en'; @endphp
<x-page-hero scene="village-path" focus="50% 55%" :title="__('নোটিফিকেশন')">
    @if(auth()->user()->unreadNotifications()->exists())
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button type="submit" class="btn-glass px-5 py-3 rounded-2xl font-bold">{{ __('সব পড়া হয়েছে') }}</button>
    </form>
@endif
</x-page-hero>
<div class="py-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden divide-y divide-slate-100">
        @forelse($notifications as $n)
            <a href="{{ route('notifications.open', $n->id) }}" class="p-4 flex items-start gap-3 hover:bg-slate-50 transition {{ $n->read_at ? '' : 'bg-brand-50/60' }}">
                <span class="w-9 h-9 rounded-xl bg-brand-100 text-brand-800 flex items-center justify-center shrink-0">
                    <i class="fa-solid {{ $n->data['icon'] ?? 'fa-bell' }}"></i>
                </span>
                <span class="flex-1 min-w-0 font-bangla">
                    <strong class="text-sm text-slate-900 block">{{ $n->data["title_{$lang}"] }}</strong>
                    <span class="text-xs text-slate-600 block break-words">{{ $n->data["body_{$lang}"] }}</span>
                    <span class="text-[10px] text-slate-500">{{ $n->created_at->locale($lang)->diffForHumans() }}</span>
                </span>
                @unless($n->read_at)
                    <span class="w-2 h-2 rounded-full bg-brand-600 mt-2" title="{{ __('নতুন') }}"></span>
                @endunless
            </a>
        @empty
            <p class="text-center py-12 text-sm text-slate-500 font-bangla">{{ __('কোনো নোটিফিকেশন নেই।') }}</p>
        @endforelse
    </div>

    {{ $notifications->links() }}
</div>
@endsection
