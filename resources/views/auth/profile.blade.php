@extends('layouts.app')

@section('title', __('Profile') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm">
        <div class="flex items-center gap-4 pb-6 border-b border-slate-100">
            <div class="w-16 h-16 rounded-2xl bg-brand-100 text-brand-800 flex items-center justify-center font-bold text-2xl shadow-inner overflow-hidden">
                @if($user->profile_photo_url)
                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                @else
                    {{ substr($user->name, 0, 1) }}
                @endif
            </div>
            <div>
                <h2 class="text-2xl font-black text-slate-900">{{ $user->name }}</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="bg-brand-600 text-white text-xs px-2.5 py-0.5 rounded-full uppercase font-bold tracking-wider">
                        {{ $user->role }}
                    </span>
                    <span class="text-xs text-slate-400">• {{ $user->email }}</span>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6 mt-6">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Profile Photo</label>
                <input type="file" name="profile_photo" accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-50 file:text-brand-700 cursor-pointer">
                @error('profile_photo') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('District') }}</label>
                    <input type="text" name="district" value="{{ old('district', $user->district) }}" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Address</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            @if($user->isExpert())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-blue-50/60 border border-blue-200">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Expert Designation</label>
                        <input type="text" name="expert_title" value="{{ old('expert_title', $user->expert_title) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Institution</label>
                        <input type="text" name="expert_organization" value="{{ old('expert_organization', $user->expert_organization) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>
            @endif

            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-sm font-bold text-slate-900 mb-3">Change Password (Leave blank to keep current)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Current Password</label>
                        <input type="password" name="current_password" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">New Password</label>
                        <input type="password" name="new_password" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>
            </div>

            <button type="submit" class="px-6 py-3 rounded-xl text-white font-bold text-sm gradient-green shadow-sm hover:shadow-md transition">
                {{ __('Profile') }} Update
            </button>
        </form>
    </div>
</div>
@endsection
