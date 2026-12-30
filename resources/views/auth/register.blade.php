@extends('layouts.app')

@section('title', __('Register') . ' - KrishiSheba')

@section('content')
<x-auth-scene scene="mustard-cart" focus="62% 60%" wide :title="__('Register')" :subtitle="app()->getLocale() === 'bn' ? 'কৃষিসেবা প্ল্যাটফর্মে আপনার ভূমিকা নির্বাচন করে অ্যাকাউন্ট তৈরি করুন' : 'Join KrishiSheba by choosing your primary platform role'">
    <div x-data="{ selectedRole: '{{ old('role', 'farmer') }}' }">
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- 1. Role Selection Radio Cards -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 font-bangla">
                    {{ app()->getLocale() === 'bn' ? 'আপনার ভূমিকা (রোল) নির্বাচন করুন *' : 'Choose Your Role *' }}
                </label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach([['farmer', 'harvest', 'fa-wheat-awn', 'Farmer'], ['buyer', 'seller', 'fa-basket-shopping', 'Buyer'], ['expert', 'leaf', 'fa-user-doctor', 'Agricultural Expert']] as [$role, $scene, $icon, $label])
                        <label class="pick h-36 sm:h-44">
                            <input type="radio" name="role" value="{{ $role }}" x-model="selectedRole" class="sr-only">
                            <img src="{{ \App\Support\StockPhoto::scene($scene) }}" alt="">
                            <span class="absolute inset-x-3 bottom-3 font-bold sm:text-lg leading-tight"><i class="fa-solid {{ $icon }} block mb-1 text-[#ffd75a]"></i>{{ __($label) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('role')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. Personal Information -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'পূর্ণ নাম *' : 'Full Name *' }}
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        {{ __('Email Address') }} *
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'মোবাইল নম্বর *' : 'Mobile Number *' }}
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="017XXXXXXXX"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'জাতীয় পরিচয়পত্র নং (NID) *' : 'National ID (NID) *' }}
                    </label>
                    <input type="text" name="nid" value="{{ old('nid') }}" required inputmode="numeric" placeholder="10 / 13 / 17 digits"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    @error('nid') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- District & Address -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 font-bangla">
                        {{ __('District') }} *
                    </label>
                    <select name="district" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <x-district-options :selected="old('district')" :placeholder="__('Select District')" />
                    </select>
                    @error('district') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'গ্রাম / থানা / বিস্তারিত ঠিকানা' : 'Village / Upazila Address' }}
                    </label>
                    <input type="text" name="address" value="{{ old('address') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
            </div>

            <!-- Extra Fields for Expert Role -->
            <div x-show="selectedRole === 'expert'" x-cloak class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-3">
                <p class="text-xs font-bold text-blue-900 uppercase tracking-wider">{{ app()->getLocale() === 'bn' ? 'কৃষি বিশেষজ্ঞ তথ্যাদি' : 'Agricultural Expert Credentials' }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Expert Designation / Title</label>
                        <input type="text" name="expert_title" value="{{ old('expert_title') }}" placeholder="e.g. Senior Agronomist / Plant Pathologist"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Institution / Organization</label>
                        <input type="text" name="expert_organization" value="{{ old('expert_organization') }}" placeholder="e.g. BARI / Sher-e-Bangla Ag. University"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Profile Photo Upload -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 font-bangla">
                    {{ app()->getLocale() === 'bn' ? 'প্রোফাইল ছবি (ঐচ্ছিক)' : 'Profile Photo (Optional)' }}
                </label>
                <input type="file" name="profile_photo" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer">
            </div>

            <!-- Passwords -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        {{ __('Password') }} *
                    </label>
                    <input type="password" name="password" required minlength="6"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1 font-bangla">
                        {{ app()->getLocale() === 'bn' ? 'পাসওয়ার্ড নিশ্চিত করুন *' : 'Confirm Password *' }}
                    </label>
                    <input type="password" name="password_confirmation" required minlength="6"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/25 hover:shadow-xl transition transform active:scale-[0.98]">
                {{ __('Register') }}
            </button>
        </form>

        <p class="text-slate-700 mt-6">
            {{ app()->getLocale() === 'bn' ? 'ইতিমধ্যে অ্যাকাউন্ট আছে?' : 'Already have an account?' }}
            <a href="{{ route('login') }}" class="font-bold text-brand-800 hover:underline">{{ __('Login') }}</a>
        </p>
    </div>
</x-auth-scene>
@endsection
