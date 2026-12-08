@extends('layouts.app')

@section('title', __('Login') . ' - KrishiSheba')

@section('content')
<div class="py-14 px-4 sm:px-6 lg:px-8 max-w-md mx-auto">
    <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl gradient-green mx-auto flex items-center justify-center text-white text-2xl shadow-lg shadow-brand-500/25 mb-3">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2 class="text-2xl font-black text-slate-900 font-bangla">{{ __('Login') }}</h2>
            <p class="text-xs text-slate-500 mt-1 font-bangla">{{ app()->getLocale() === 'bn' ? 'আপনার কৃষিসেবা অ্যাকাউন্টে প্রবেশ করুন' : 'Sign in to access your role dashboard' }}</p>
        </div>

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
                <a href="{{ route('password.request') }}" class="text-brand-600 hover:text-brand-700 font-semibold transition">
                    {{ app()->getLocale() === 'bn' ? 'পাসওয়ার্ড ভুলে গেছেন?' : 'Forgot password?' }}
                </a>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/25 hover:shadow-xl transition transform active:scale-[0.98]">
                {{ __('Login') }}
            </button>
        </form>

        <!-- Quick 1-Click Demo Login Bar -->
        <div class="mt-8 pt-6 border-t border-slate-100">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider text-center mb-3">
                {{ app()->getLocale() === 'bn' ? 'ডেমো টেস্ট অ্যাকাউন্ট (১-ক্লিক পূরণ)' : 'Quick Demo Accounts (1-Click Auto Fill)' }}
            </p>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <button type="button" onclick="fillCredentials('farmer.rahim@krishisheba.com', 'password123')" 
                        class="p-2 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-900 font-bold transition text-left flex items-center gap-2">
                    <i class="fa-solid fa-wheat-awn text-amber-600"></i>
                    <span>Farmer Rahim</span>
                </button>
                <button type="button" onclick="fillCredentials('buyer.sumon@krishisheba.com', 'password123')" 
                        class="p-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-900 font-bold transition text-left flex items-center gap-2">
                    <i class="fa-solid fa-basket-shopping text-emerald-600"></i>
                    <span>Buyer Sumon</span>
                </button>
                <button type="button" onclick="fillCredentials('dr.hasan@krishisheba.com', 'password123')" 
                        class="p-2 rounded-xl bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-900 font-bold transition text-left flex items-center gap-2">
                    <i class="fa-solid fa-user-doctor text-blue-600"></i>
                    <span>Expert Dr. Hasan</span>
                </button>
                <button type="button" onclick="fillCredentials('admin@krishisheba.com', 'password123')" 
                        class="p-2 rounded-xl bg-purple-50 hover:bg-purple-100 border border-purple-200 text-purple-900 font-bold transition text-left flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-purple-600"></i>
                    <span>System Admin</span>
                </button>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6 font-bangla">
            {{ app()->getLocale() === 'bn' ? 'অ্যাকাউন্ট নেই?' : "Don't have an account?" }} 
            <a href="{{ route('register') }}" class="font-bold text-brand-700 hover:underline">{{ __('Register') }}</a>
        </p>
    </div>
</div>

<script>
    function fillCredentials(email, password) {
        document.getElementById('login_email').value = email;
        document.getElementById('login_password').value = password;
    }
</script>
@endsection
