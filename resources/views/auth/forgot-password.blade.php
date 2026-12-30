@extends('layouts.app')

@section('title', app()->getLocale() === 'bn' ? 'পাসওয়ার্ড রিসেট - কৃষিসেবা' : 'Reset Password - KrishiSheba')

@section('content')
<x-auth-scene scene="sunset-paddy" :title="app()->getLocale() === 'bn' ? 'পাসওয়ার্ড রিসেট করুন' : 'Reset Your Password'" :subtitle="__('আপনার নিবন্ধিত ইমেইল দিন। পাসওয়ার্ড বদলানোর একটি লিংক পাঠানো হবে।')">
        @if($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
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

            <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm gradient-green shadow-lg shadow-brand-600/25 hover:shadow-xl transition transform active:scale-[0.98]">
                {{ __('রিসেট লিংক পাঠান') }}
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            {{ app()->getLocale() === 'bn' ? 'পাসওয়ার্ড মনে পড়েছে?' : 'Remember your password?' }}
            <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700">
                {{ __('Login') }}
            </a>
        </div>
</x-auth-scene>
@endsection
