@extends('layouts.app')

@section('title', 'নতুন কৃষি উপকরণ যোগ - KrishiSheba Admin')

@section('content')
<div class="py-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm space-y-6">
        <div class="pb-4 border-b border-slate-100">
            <h1 class="text-2xl font-black text-slate-900 font-bangla">নতুন কৃষি উপকরণ যোগ করুন</h1>
            <p class="text-xs text-slate-500 font-bangla">বীজ, সার বা কৃষি যন্ত্রপাতির তথ্য ও মূল্য প্রদান করুন</p>
        </div>

        <form method="POST" action="{{ route('admin.supplies.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">উপকরণের নাম (বাংলায়) *</label>
                    <input type="text" name="name_bn" value="{{ old('name_bn') }}" required placeholder="যেমন: উন্নত জিংক সালফেট সার"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bangla">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Supply Name (English) *</label>
                    <input type="text" name="name_en" value="{{ old('name_en') }}" required placeholder="e.g. Zinc Sulphate Micronutrient"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">ক্যাটাগরি *</label>
                    <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">
                        <option value="seed">বীজ (Certified Seed)</option>
                        <option value="fertilizer">সার ও মাটি (Fertilizer)</option>
                        <option value="tool">কৃষি যন্ত্রপাতি (Tool/Sprayer)</option>
                        <option value="pesticide">জৈব বালাইনাশক (Bio-Pesticide)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">দর (টাকা) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="1" step="0.5"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-brand-700 focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">একক *</label>
                    <select name="unit" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500">
                        <option value="bag">ব্যাগ (bag)</option>
                        <option value="packet">প্যাকেট (packet)</option>
                        <option value="bottle">বোতল (bottle)</option>
                        <option value="piece">পিস (piece)</option>
                        <option value="kg">কেজি (kg)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">মজুদ সংখ্যা (Stock) *</label>
                <input type="number" name="stock" value="{{ old('stock', 50) }}" required min="0"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bold">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">বিস্তারিত বিবরণ ও নির্দেশিকা</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 font-bangla">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">উপকরণের ছবি (ঐচ্ছিক)</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 cursor-pointer">
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <a href="{{ route('admin.supplies') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                    বাতিল
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-md">
                    যুক্ত করুন
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
