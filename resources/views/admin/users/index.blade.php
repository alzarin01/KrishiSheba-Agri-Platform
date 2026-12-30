@extends('layouts.app')

@section('title', __('ব্যবহারকারী ব্যবস্থাপনা') . ' - KrishiSheba Admin')

@section('content')
<x-page-hero scene="farmers" focus="50% 60%" :title="__('প্ল্যাটফর্ম ব্যবহারকারী তালিকা')"
    :subtitle="__('সকল কৃষক, ক্রেতা, কৃষি বিশেষজ্ঞ ও প্রশাসকদের রোল এবং তথ্য নিয়ন্ত্রণ করুন')">
    <!-- Role Filter Tabs -->
<div class="flex flex-wrap gap-1 bg-white p-1 rounded-2xl border border-slate-200 text-xs">
    <a href="{{ route('admin.users') }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ !request('role') ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">{{ __('সবাই') }}</a>
    <a href="{{ route('admin.users', ['role' => 'farmer']) }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ request('role') === 'farmer' ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">{{ __('কৃষক') }}</a>
    <a href="{{ route('admin.users', ['role' => 'buyer']) }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ request('role') === 'buyer' ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">{{ __('ক্রেতা') }}</a>
    <a href="{{ route('admin.users', ['role' => 'expert']) }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ request('role') === 'expert' ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">{{ __('বিশেষজ্ঞ') }}</a>
    <a href="{{ route('admin.users', ['role' => 'admin']) }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ request('role') === 'admin' ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">{{ __('অ্যাডমিন') }}</a>
</div>
</x-page-hero>
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">{{ __('নাম ও ইমেইল') }}</th>
                        <th class="py-4 px-6 font-bangla">{{ __('রোল (Role)') }}</th>
                        <th class="py-4 px-6 font-bangla">{{ __('মোবাইল ও জেলা') }}</th>
                        <th class="py-4 px-6 font-bangla">{{ __('বিশেষজ্ঞ টাইটেল / এনআইডি') }}</th>
                        <th class="py-4 px-6 font-bangla text-center">{{ __('নিবন্ধনের তারিখ') }}</th>
                        <th class="py-4 px-6 font-bangla text-center">{{ __('যাচাই অবস্থা') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-brand-100 text-brand-800 flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ mb_substr($u->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <strong class="text-slate-900 block font-bangla">{{ $u->name }}</strong>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $u->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full uppercase font-bold text-[10px] {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($u->role === 'expert' ? 'bg-blue-100 text-blue-800' : ($u->role === 'farmer' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800')) }}">
                                    {{ __(ucfirst($u->role)) }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-slate-800 block">{{ $u->phone ?? 'N/A' }}</span>
                                <span class="text-[10px] text-slate-400">{{ __($u->district ?? '-') }}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-600">
                                @if($u->isExpert())
                                    <strong class="text-slate-800 block text-[11px]">{{ $u->expert_title }}</strong>
                                    <span class="text-[10px] text-slate-400 block">{{ $u->expert_organization }}</span>
                                    <span class="font-mono text-[10px]">NID: {{ $u->nid ?? 'N/A' }}</span>
                                @else
                                    <span class="font-mono text-[11px]">{{ $u->nid ?? 'NID N/A' }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center text-slate-500">
                                {{ $u->created_at->format('d M, Y') }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($u->is_verified)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 font-bangla">
                                        <i class="fa-solid fa-check text-[8px] mr-0.5"></i> {{ __('যাচাইকৃত') }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 font-bangla">{{ __('যাচাই বাকি') }}</span>
                                @endif
                                @if($u->isExpert())
                                    <form method="POST" action="{{ route('admin.users.verify', $u->id) }}" class="mt-2">
                                        @csrf
                                        <button type="submit" class="font-bold font-bangla hover:underline {{ $u->is_verified ? 'text-red-600' : 'text-brand-700' }}">{{ $u->is_verified ? __('যাচাই বাতিল') : __('যাচাই করুন') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 font-bangla">
                                {{ __('কোনো ব্যবহারকারী পাওয়া যায়নি।') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $users->links() }}
    </div>
</div>
@endsection
