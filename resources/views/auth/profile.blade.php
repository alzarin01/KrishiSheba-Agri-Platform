@extends('layouts.app')

@section('title', __('Profile') . ' - KrishiSheba')

@section('content')
@php $sceneOf = ['farmer' => 'harvest', 'buyer' => 'seller', 'expert' => 'leaf', 'admin' => 'aerial-paddy']; @endphp
<x-page-hero :scene="$sceneOf[$user->role] ?? 'village-path'" :focus="$user->role === 'buyer' ? '50% 16%' : '50% 36%'" :title="$user->name" :subtitle="$user->email" :note="__(ucfirst($user->role))" />
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10 pb-10 font-bangla">
    <div class="glass rounded-[2rem] p-6 sm:p-10">
        <div class="w-28 h-28 -mt-16 sm:-mt-20 rounded-[1.75rem] bg-[#f7c325] text-brand-950 grid place-items-center font-extrabold text-5xl overflow-hidden border-4 border-white shadow-xl">
            @if($user->profile_photo_url)
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
            @else
                {{ mb_substr($user->name, 0, 1) }}
            @endif
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6 mt-6">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('প্রোফাইল ছবি') }}</label>
                <input type="file" name="profile_photo" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 cursor-pointer">
                @error('profile_photo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('পূর্ণ নাম') }}</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('মোবাইল নম্বর') }}</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('District') }}</label>
                    <select name="district" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500"><x-district-options :selected="old('district', $user->district)" /></select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('ঠিকানা') }}</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            @if($user->isExpert())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-blue-50/60 border border-blue-200">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('পদবি') }}</label>
                        <input type="text" name="expert_title" value="{{ old('expert_title', $user->expert_title) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('প্রতিষ্ঠান') }}</label>
                        <input type="text" name="expert_organization" value="{{ old('expert_organization', $user->expert_organization) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>
            @endif

            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-sm font-bold text-slate-900 mb-3">{{ __('পাসওয়ার্ড পরিবর্তন (না বদলালে খালি রাখুন)') }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('বর্তমান পাসওয়ার্ড') }}</label>
                        <input type="password" name="current_password" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('নতুন পাসওয়ার্ড') }}</label>
                        <input type="password" name="new_password" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>
            </div>

            <button type="submit" class="px-6 py-3 rounded-xl text-white font-bold text-sm gradient-green shadow-sm hover:shadow-md transition">
                {{ __('প্রোফাইল আপডেট করুন') }}
            </button>
        </form>
    </div>
</div>
@endsection
