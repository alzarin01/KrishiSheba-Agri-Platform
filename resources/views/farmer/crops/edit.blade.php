@extends('layouts.app')

@section('title', __('ফসল সম্পাদনা') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="transplanting" focus="50% 60%" :title="__('ফসল সম্পাদনা করুন')"
    :subtitle="__('ফসলের মূল্য বা তথ্য পরিবর্তন করুন')" />
<div class="py-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm space-y-6">
        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs space-y-1">
                <p class="font-bold font-bangla">{{ __('অনুগ্রহ করে নিচের ত্রুটিগুলো ঠিক করুন') }}:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('farmer.crops.update', $crop->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('ফসলের নাম (বাংলায়)') }} *</label>
                    <input type="text" name="name_bn" value="{{ old('name_bn', $crop->name_bn) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bangla">
                    @error('name_bn') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Crop Name (in English) *</label>
                    <input type="text" name="name_en" value="{{ old('name_en', $crop->name_en) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                    @error('name_en') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('বিভাগ') }} *</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (old('category_id', $crop->category_id) == $cat->id) ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'bn' ? $cat->name_bn : $cat->name_en }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('দর (টাকা)') }} *</label>
                    <input type="number" name="price" value="{{ old('price', $crop->price) }}" required min="1" step="0.5"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bold text-brand-700">
                    @error('price') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('পরিমাপের একক') }} *</label>
                    <select name="unit" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">
                        <option value="kg" {{ old('unit', $crop->unit) === 'kg' ? 'selected' : '' }}>{{ __('কেজি (kg)') }}</option>
                        <option value="mon" {{ old('unit', $crop->unit) === 'mon' ? 'selected' : '' }}>{{ __('মণ (mon)') }}</option>
                        <option value="sack" {{ old('unit', $crop->unit) === 'sack' ? 'selected' : '' }}>{{ __('বস্তা (sack)') }}</option>
                        <option value="piece" {{ old('unit', $crop->unit) === 'piece' ? 'selected' : '' }}>{{ __('পিস (piece)') }}</option>
                    </select>
                    @error('unit') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('মজুদ পরিমাণ') }} *</label>
                    <input type="number" name="stock" value="{{ old('stock', $crop->stock) }}" required min="0" step="0.5"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bold">
                    @error('stock') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('জেলা') }} *</label>
                    <select name="district" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500"><x-district-options :selected="old('district', $crop->district)" /></select>
                    @error('district') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('উপজেলা / এলাকা') }}</label>
                    <input type="text" name="location" value="{{ old('location', $crop->location) }}" placeholder="{{ __('যেমন: শিবগঞ্জ, বগুড়া') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                    @error('location') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('ফসল সংগ্রহের তারিখ') }}</label>
                    <input type="date" name="harvest_date" value="{{ old('harvest_date', $crop->harvest_date ? $crop->harvest_date->format('Y-m-d') : '') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                    @error('harvest_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('ফসলের বিবরণ') }}</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">{{ old('description', $crop->description) }}</textarea>
                @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div x-data="{ previewUrl: null }" class="space-y-3">
                @if($crop->image_url)
                    <div>
                        <span class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('বর্তমান ছবি') }}</span>
                        <img src="{{ $crop->image_url }}" alt="{{ $crop->name_en }}" class="w-40 h-32 object-cover rounded-2xl border border-slate-200 shadow-sm">
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('নতুন ছবি (ঐচ্ছিক)') }}</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                           @change="const f = $event.target.files[0]; if(f){ previewUrl = URL.createObjectURL(f); } else { previewUrl = null; }"
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 cursor-pointer">
                    <p class="text-[11px] text-slate-400 mt-1">{{ __('JPEG, PNG, JPG, WEBP, GIF (সর্বোচ্চ ৫ মেগাবাইট)') }}</p>
                    @error('image') <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p> @enderror
                    <template x-if="previewUrl">
                        <div class="mt-3">
                            <span class="block text-[11px] font-bold text-brand-700 mb-1 font-bangla">{{ __('নতুন নির্বাচিত ছবি') }}:</span>
                            <img :src="previewUrl" alt="New Crop Preview" class="w-40 h-32 object-cover rounded-2xl border border-brand-200 shadow-sm">
                        </div>
                    </template>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('farmer.crops') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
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
