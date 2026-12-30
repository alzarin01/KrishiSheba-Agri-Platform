@extends('layouts.app')

@section('title', __('Login') . ' - KrishiSheba')

@section('content')
<x-auth-scene scene="village-path" :title="__('Login')" :subtitle="app()->getLocale() === 'bn' ? 'আপনার কৃষিসেবা অ্যাকাউন্টে প্রবেশ করুন' : 'Sign in to access your role dashboard'">
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ __('Email Address') }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </span>
                    <input type="email" name="email" id="login_email" value="{{ old('email') }}" required autofocus
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ __('Password') }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-key text-sm"></i>
                    </span>
                    <input type="password" name="password" id="login_password" required
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-brand-600 focus:ring-brand-500">
                    <span class="text-slate-600">{{ __('Remember me') }}</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-brand-800 hover:underline font-semibold transition">
                    {{ app()->getLocale() === 'bn' ? 'পাসওয়ার্ড ভুলে গেছেন?' : 'Forgot password?' }}
                </a>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/25 hover:shadow-xl transition transform active:scale-[0.98]">
                {{ __('Login') }}
            </button>
        </form>

        <!-- Quick 1-Click Demo Login Bar -->
        <div class="mt-8 pt-6 border-t-2 border-dashed border-brand-700/25">
            <p class="text-sm font-semibold text-slate-700 mb-3">{{ app()->getLocale() === 'bn' ? 'ডেমো টেস্ট অ্যাকাউন্ট (১-ক্লিক পূরণ)' : 'Quick Demo Accounts (1-Click Auto Fill)' }}</p>
            <div class="grid grid-cols-4 gap-2.5">
                @foreach([
                    ['farmer.rahim@krishisheba.com', 'harvest', 'Farmer', 'Rahim'],
                    ['buyer.zarin@krishisheba.com', 'seller', 'Buyer', 'Zarin'],
                    ['dr.hasan@krishisheba.com', 'leaf', 'বিশেষজ্ঞ', 'Dr. Hasan'],
                    ['admin@krishisheba.com', 'aerial-paddy', 'Admin', 'System'],
                ] as [$email, $scene, $role, $who])
                    <button type="button" onclick="fillCredentials('{{ $email }}', 'password123')" class="pick h-28 text-left">
                        <img src="{{ \App\Support\StockPhoto::scene($scene) }}" alt="">
                        <span class="absolute inset-x-2.5 bottom-2 text-sm font-bold leading-tight">{{ __($role) }}<span class="block text-xs font-normal">{{ $who }}</span></span>
                    </button>
                @endforeach
            </div>
        </div>

        <p class="text-slate-700 mt-6">
            {{ app()->getLocale() === 'bn' ? 'অ্যাকাউন্ট নেই?' : "Don't have an account?" }}
            <a href="{{ route('register') }}" class="font-bold text-brand-800 hover:underline">{{ __('Register') }}</a>
        </p>
</x-auth-scene>

<script>
    function fillCredentials(email, password) {
        document.getElementById('login_email').value = email;
        document.getElementById('login_password').value = password;
    }
</script>
@endsection
