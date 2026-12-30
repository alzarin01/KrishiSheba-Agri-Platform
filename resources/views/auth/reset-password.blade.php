@extends('layouts.app')

@section('title', __('নতুন পাসওয়ার্ড') . ' - KrishiSheba')

@section('content')
<x-auth-scene scene="sunset-paddy" :title="__('নতুন পাসওয়ার্ড')">
        @if($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5 font-bangla">{{ __('নতুন পাসওয়ার্ড') }}</label>
                <input id="password" type="password" name="password" required minlength="6" autocomplete="new-password" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5 font-bangla">{{ __('নতুন পাসওয়ার্ড আবার লিখুন') }}</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm gradient-green font-bangla">{{ __('পাসওয়ার্ড পরিবর্তন করুন') }}</button>
        </form>
</x-auth-scene>
@endsection
