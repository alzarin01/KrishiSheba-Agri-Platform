@extends('layouts.app')

@section('title', __('বিশেষজ্ঞকে প্রশ্ন করুন') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="leaf" focus="50% 50%" :title="__('কৃষি বিশেষজ্ঞকে প্রশ্ন করুন')"
    :subtitle="__('ফসলের রোগের লক্ষণ ও পাতার ছবিসহ বিস্তারিত জানান। আমাদের কৃষিবিদরা দ্রুত সমাধান পাঠাবেন।')" />
<div class="py-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm space-y-6">
        <form method="POST" action="{{ route('farmer.advice.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('আক্রান্ত ফসলের নাম') }} *</label>
                    <input type="text" name="crop_name" value="{{ old('crop_name') }}" required placeholder="{{ __('যেমন: আলু, ধান, টমেটো, মরিচ') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bangla">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('নির্দিষ্ট বিশেষজ্ঞ নির্বাচন (ঐচ্ছিক)') }}</label>
                    <select name="expert_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">
                        <option value="">{{ __('উন্মুক্ত (যেকোনো বিশেষজ্ঞ উত্তর দিতে পারবেন)') }}</option>
                        @foreach($experts as $exp)
                            @php $r = $exp->rating(); @endphp
                            <option value="{{ $exp->id }}" @selected((int) old('expert_id') === $exp->id)>{{ $exp->name }} ({{ $exp->expert_title ?? 'Agronomist' }}){{ $r['count'] ? " ★{$r['avg']} ({$r['count']})" : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('সমস্যার মূল শিরোনাম') }} *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="{{ __('যেমন: আলুর পাতার কিনারা কালো হয়ে পচে যাচ্ছে') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bangla">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('সমস্যার বিস্তারিত বর্ণনা') }} *</label>
                <textarea name="description" rows="4" required placeholder="{{ __('ফসলের বয়স কত? কতদিন ধরে রোগ দেখা যাচ্ছে? আগে কোনো সার বা স্প্রে করেছেন কিনা বিস্তারিত লিখুন...') }}"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('আক্রান্ত পাতা বা কাণ্ডের ছবি আপলোড করুন') }}</label>
                <input type="file" name="photo" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 cursor-pointer">
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('farmer.advice') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                    {{ __('বাতিল') }}
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-md">
                    {{ __('প্রশ্ন জমা দিন') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
