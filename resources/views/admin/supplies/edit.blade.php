@extends('layouts.app')

@section('title', __('কৃষি উপকরণ সম্পাদনা') . ' - KrishiSheba Admin')

@section('content')
<x-page-hero scene="compost" focus="50% 45%" :title="__('কৃষি উপকরণ সম্পাদনা')"
    :subtitle="__('উপকরণের মূল্য ও মজুদ আপডেট করুন')" />
<div class="py-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm space-y-6">
        <form method="POST" action="{{ route('admin.supplies.update', $supply->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('উপকরণের নাম (বাংলায়)') }} *</label>
                    <input type="text" name="name_bn" value="{{ old('name_bn', $supply->name_bn) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bangla">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Supply Name (English) *</label>
                    <input type="text" name="name_en" value="{{ old('name_en', $supply->name_en) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('ক্যাটাগরি') }} *</label>
                    <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">
                        <option value="seed" {{ $supply->category === 'seed' ? 'selected' : '' }}>{{ __('বীজ (Certified Seed)') }}</option>
                        <option value="fertilizer" {{ $supply->category === 'fertilizer' ? 'selected' : '' }}>{{ __('সার ও মাটি (Fertilizer)') }}</option>
                        <option value="tool" {{ $supply->category === 'tool' ? 'selected' : '' }}>{{ __('কৃষি যন্ত্রপাতি (Tool/Sprayer)') }}</option>
                        <option value="pesticide" {{ $supply->category === 'pesticide' ? 'selected' : '' }}>{{ __('জৈব বালাইনাশক (Bio-Pesticide)') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('দর (টাকা)') }} *</label>
                    <input type="number" name="price" value="{{ old('price', $supply->price) }}" required min="1" step="0.5"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-brand-700 focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('একক') }} *</label>
                    <select name="unit" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500">
                        <option value="bag" {{ $supply->unit === 'bag' ? 'selected' : '' }}>{{ __('ব্যাগ (bag)') }}</option>
                        <option value="packet" {{ $supply->unit === 'packet' ? 'selected' : '' }}>{{ __('প্যাকেট (packet)') }}</option>
                        <option value="bottle" {{ $supply->unit === 'bottle' ? 'selected' : '' }}>{{ __('বোতল (bottle)') }}</option>
                        <option value="piece" {{ $supply->unit === 'piece' ? 'selected' : '' }}>{{ __('পিস (piece)') }}</option>
                        <option value="kg" {{ $supply->unit === 'kg' ? 'selected' : '' }}>{{ __('কেজি (kg)') }}</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('মজুদ সংখ্যা (Stock)') }} *</label>
                    <input type="number" name="stock" value="{{ old('stock', $supply->stock) }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bold">
                </div>
                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
                        <input type="checkbox" name="is_active" value="1" {{ $supply->is_active ? 'checked' : '' }} class="rounded text-brand-600">
                        <span>{{ __('সক্রিয় হিসেবে বাজারে প্রদর্শন করুন') }}</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('বিস্তারিত বিবরণ') }}</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">{{ old('description', $supply->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('নতুন ছবি (ঐচ্ছিক)') }}</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 cursor-pointer">
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.supplies') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                    {{ __('বাতিল') }}
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-md">
                    {{ __('আপডেট করুন') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
