@extends('layouts.app')

@section('title', app()->getLocale() === 'bn' ? 'পাসওয়ার্ড রিসেট - কৃষিসেবা' : 'Reset Password - KrishiSheba')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100">
        
        <div class="text-center mb-6">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl shadow-inner mb-3">
                <i class="fa-solid fa-key"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-900">
                {{ app()->getLocale() === 'bn' ? 'পাসওয়ার্ড রিসেট করুন' : 'Reset Your Password' }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                {{ app()->getLocale() === 'bn' 
                    ? 'আপনার নিবন্ধিত ইমেইল ও ফোন নম্বর যাচাই করে নতুন পাসওয়ার্ড সেট করুন' 
                    : 'Verify your registered email & phone to set a new password' }}
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ __('Email') }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="user@example.com"
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ __('Phone Number') }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-phone text-sm"></i>
                    </span>
                    <input type="text" name="phone" value="{{ old('phone') }}" required
                           placeholder="017XXXXXXXX"
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>
            </div>

            <!-- New Password -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ app()->getLocale() === 'bn' ? 'নতুন পাসওয়ার্ড' : 'New Password' }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </span>
                    <input type="password" name="password" required minlength="6"
                           placeholder="••••••••"
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ app()->getLocale() === 'bn' ? 'নতুন পাসওয়ার্ড নিশ্চিত করুন' : 'Confirm New Password' }}
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </span>
                    <input type="password" name="password_confirmation" required minlength="6"
                           placeholder="••••••••"
                           class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition">
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/25 hover:shadow-xl transition transform active:scale-[0.98]">
                {{ app()->getLocale() === 'bn' ? 'পাসওয়ার্ড রিসেট সম্পন্ন করুন' : 'Complete Password Reset' }}
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            {{ app()->getLocale() === 'bn' ? 'পাসওয়ার্ড মনে পড়েছে?' : 'Remember your password?' }}
            <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700">
                {{ __('Login') }}
            </a>
        </div>
    </div>
</div>
@endsection
