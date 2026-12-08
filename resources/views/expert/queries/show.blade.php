@extends('layouts.app')

@section('title', 'প্রেসক্রিপশন প্রদান - KrishiSheba')

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm space-y-6">
        
        <!-- Header -->
        <div class="flex justify-between items-start pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full font-bangla">
                    আক্রান্ত ফসল: {{ $query->crop_name }}
                </span>
                <h1 class="text-2xl font-black text-slate-900 mt-2 font-bangla">{{ $query->title }}</h1>
                <p class="text-xs text-slate-400">তারিখ: {{ $query->created_at->format('d M, Y h:i A') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $query->status === 'answered' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $query->status === 'answered' ? 'উত্তর সম্পন্ন' : 'অপেক্ষমাণ' }}
            </span>
        </div>

        <!-- Farmer Card -->
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs font-bangla">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-brand-100 text-brand-800 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-wheat-awn"></i>
                </div>
                <div>
                    <strong class="text-slate-900 block text-sm">{{ $query->farmer->name }}</strong>
                    <span class="text-slate-500">{{ $query->farmer->district }} • মোবাইল: {{ $query->farmer->phone }}</span>
                </div>
            </div>
            <span class="text-slate-400">৭ দিনের পরামর্শ গ্রাহক</span>
        </div>

        <!-- Problem Description -->
        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 font-bangla">কৃষকের বর্ণিত লক্ষণ ও বিবরণ:</h4>
            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-bangla p-4 rounded-2xl bg-slate-50 border border-slate-200 whitespace-pre-line">
                {{ $query->description }}
            </p>
        </div>

        <!-- Attached Photo -->
        @if($query->photo)
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 font-bangla">সংযুক্ত আক্রান্ত পাতা বা কাণ্ডের ছবি:</h4>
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
                    বিশেষজ্ঞ প্রেসক্রিপশন ও প্রতিকার নির্দেশিকা *
                </label>
                <textarea name="expert_reply" rows="6" required placeholder="রোগের সঠিক নাম, তাৎক্ষণিক করণীয়, জৈব সমাধান এবং প্রয়োজনীয় রাসায়নিক ছত্রাকনাশকের নাম ও প্রতি লিটার পানিতে প্রয়োগ মাত্রা উল্লেখ করুন..."
                          class="w-full p-4 rounded-2xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-brand-500 font-bangla leading-relaxed">{{ old('expert_reply', $query->expert_reply) }}</textarea>
                @error('expert_reply') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('expert.queries') }}" class="text-xs text-slate-500 hover:underline font-bangla">
                    &larr; প্রশ্ন তালিকায় ফিরে যান
                </a>
                <button type="submit" class="px-6 py-3 rounded-xl gradient-green text-white font-bold text-xs shadow-md font-bangla">
                    <i class="fa-solid fa-paper-plane mr-1.5"></i> প্রেসক্রিপশন পাঠান
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
