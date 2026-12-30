@extends('layouts.app')

@section('title', __('প্রেসক্রিপশন প্রদান') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="blight" :title="$query->title" :note="__('আক্রান্ত ফসল') . ': ' . $query->crop_name" :subtitle="__('তারিখ') . ': ' . $query->created_at->format('d M, Y h:i A')">
    <p class="glass-dark rounded-2xl px-5 py-3 font-bold"><i class="fa-solid {{ $query->status === 'answered' ? 'fa-circle-check text-[#b6f07a]' : 'fa-hourglass-half text-[#ffd75a]' }} mr-1"></i> {{ $query->status === 'answered' ? __('উত্তর সম্পন্ন') : __('অপেক্ষমাণ') }}</p>
</x-page-hero>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10 pb-10">
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm space-y-6">
        <!-- Farmer Card -->
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs font-bangla">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-800 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-wheat-awn"></i>
                </div>
                <div>
                    <strong class="text-slate-900 block text-sm">{{ $query->farmer->name }}</strong>
                    <span class="text-slate-500">{{ __($query->farmer->district) }} • {{ __('মোবাইল') }}: {{ $query->farmer->phone }}</span>
                </div>
            </div>
            <span class="text-slate-400">{{ __('৭ দিনের পরামর্শ গ্রাহক') }}</span>
        </div>

        <!-- Problem Description -->
        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 font-bangla">{{ __('কৃষকের বর্ণিত লক্ষণ ও বিবরণ') }}:</h4>
            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-bangla p-4 rounded-2xl bg-slate-50 border border-slate-200 whitespace-pre-line text-base">{{ $query->description }}</p>
        </div>

        <!-- Attached Photo -->
        @if($query->photo)
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 font-bangla">{{ __('সংযুক্ত আক্রান্ত পাতা বা কাণ্ডের ছবি') }}:</h4>
                <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 max-w-md">
                    <img src="{{ asset('storage/' . $query->photo) }}" alt="Diseased Crop" class="w-full h-auto object-cover">
                </div>
            </div>
        @endif

        <!-- Prescription Submission Form -->
        <form method="POST" action="{{ route('expert.queries.reply', $query->id) }}" class="pt-6 border-t border-slate-100 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">
                    {{ __('বিশেষজ্ঞ প্রেসক্রিপশন ও প্রতিকার নির্দেশিকা') }} *
                </label>
                <textarea name="expert_reply" rows="6" required placeholder="{{ __('রোগের সঠিক নাম, তাৎক্ষণিক করণীয়, জৈব সমাধান এবং প্রয়োজনীয় রাসায়নিক ছত্রাকনাশকের নাম ও প্রতি লিটার পানিতে প্রয়োগ মাত্রা উল্লেখ করুন...') }}"
                          class="w-full p-4 rounded-2xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-brand-500 font-bangla leading-relaxed">{{ old('expert_reply', $query->expert_reply) }}</textarea>
                @error('expert_reply') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('expert.queries') }}" class="text-xs text-slate-500 hover:underline font-bangla">
                    <i class="fa-solid fa-arrow-left text-xs mr-0.5"></i> {{ __('প্রশ্ন তালিকায় ফিরে যান') }}
                </a>
                <button type="submit" class="px-6 py-3 rounded-xl gradient-green text-white font-bold text-xs shadow-md font-bangla">
                    <i class="fa-solid fa-paper-plane mr-1.5"></i> {{ __('প্রেসক্রিপশন পাঠান') }}
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
