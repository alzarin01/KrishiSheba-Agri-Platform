@extends('layouts.app')

@section('title', __('নতুন কৃষি নিবন্ধ প্রকাশ') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="paddy-path" focus="50% 60%" :title="__('নতুন কৃষি নির্দেশিকা প্রকাশ করুন')"
    :subtitle="__('চাষাবাদ কৌশল, কীটশত্রু দমন ও মাটির উর্বরতা বিষয়ে কৃষকদের জন্য তথ্যবহুল নিবন্ধ ও ডাউনলোডযোগ্য গাইড আপলোড করুন')" />
<div class="py-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm space-y-6">
        <form method="POST" action="{{ route('expert.articles.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('নিবন্ধের শিরোনাম (বাংলায়)') }} *</label>
                    <input type="text" name="title_bn" value="{{ old('title_bn') }}" required placeholder="{{ __('যেমন: আলুর লেট ব্লাইট রোগ দমন') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bangla">
                    @error('title_bn') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Article Title (English) *</label>
                    <input type="text" name="title_en" value="{{ old('title_en') }}" required placeholder="e.g. Potato Late Blight Management"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                    @error('title_en') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('বিভাগ / ক্যাটাগরি') }} *</label>
                <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">
                    <option value="soil">{{ __('মাটি ও জৈব সার ব্যবস্থাপনা (Soil & Fertilizer)') }}</option>
                    <option value="pest_control">{{ __('বালাই ও রোগ দমন (Pest & Disease Control)') }}</option>
                    <option value="crop_cultivation">{{ __('উন্নত ফসল উৎপাদন কৌশল (Crop Cultivation)') }}</option>
                    <option value="organic_farming">{{ __('পরিবেশবান্ধব জৈব চাষ (Organic Farming)') }}</option>
                    <option value="modern_tech">{{ __('স্মার্ট এগ্রিটেক ও যন্ত্রপাতি (Modern AgTech)') }}</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('সারসংক্ষেপ (সংক্ষিপ্ত পরিচিতি)') }} *</label>
                <textarea name="summary" rows="2" required placeholder="{{ __('নিবন্ধের প্রধান মূলভাব ১-২ লাইনে লিখুন...') }}"
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">{{ old('summary') }}</textarea>
                @error('summary') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('মূল বিস্তারিত বিষয়বস্তু (Content)') }} *</label>
                <textarea name="content" rows="8" required placeholder="{{ __('ধাপে ধাপে কৃষকদের জন্য করণীয় নির্দেশিকা, সতর্কতা ও বৈজ্ঞানিক তথ্য লিখুন...') }}"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:ring-2 focus:ring-brand-500 font-bangla leading-relaxed">{{ old('content') }}</textarea>
                @error('content') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('কভার ছবি (ঐচ্ছিক)') }}</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 cursor-pointer">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('ডাউনলোডযোগ্য গাইড ফাইল (PDF/DOC)') }}</label>
                    <input type="file" name="guide_file" accept=".pdf,.doc,.docx,.txt"
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 cursor-pointer">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('expert.articles') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                    {{ __('বাতিল') }}
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-md">
                    {{ __('প্রকাশ করুন') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
