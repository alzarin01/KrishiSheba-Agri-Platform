@extends('layouts.app')

@section('title', 'ব্যবহারকারী ব্যবস্থাপনা - KrishiSheba Admin')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 font-bangla">প্ল্যাটফর্ম ব্যবহারকারী তালিকা</h1>
            <p class="text-xs text-slate-500 font-bangla">সকল কৃষক, ক্রেতা, কৃষি বিশেষজ্ঞ ও প্রশাসকদের রোল এবং তথ্য নিয়ন্ত্রণ করুন</p>
        </div>

        <!-- Role Filter Tabs -->
        <div class="flex flex-wrap gap-1 bg-white p-1 rounded-2xl border border-slate-200 text-xs">
            <a href="{{ route('admin.users') }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ !request('role') ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">সবাই</a>
            <a href="{{ route('admin.users', ['role' => 'farmer']) }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ request('role') === 'farmer' ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">কৃষক</a>
            <a href="{{ route('admin.users', ['role' => 'buyer']) }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ request('role') === 'buyer' ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">ক্রেতা</a>
            <a href="{{ route('admin.users', ['role' => 'expert']) }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ request('role') === 'expert' ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">বিশেষজ্ঞ</a>
            <a href="{{ route('admin.users', ['role' => 'admin']) }}" class="px-3 py-1.5 rounded-xl font-bold transition {{ request('role') === 'admin' ? 'gradient-green text-white' : 'text-slate-600 hover:text-brand-700' }}">অ্যাডমিন</a>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">নাম ও ইমেইল</th>
                        <th class="py-4 px-6 font-bangla">রোল (Role)</th>
                        <th class="py-4 px-6 font-bangla">মোবাইল ও জেলা</th>
                        <th class="py-4 px-6 font-bangla">বিশেষজ্ঞ টাইটেল / এনআইডি</th>
                        <th class="py-4 px-6 font-bangla text-center">নিবন্ধনের তারিখ</th>
                        <th class="py-4 px-6 font-bangla text-center">যাচাই অবস্থা</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-brand-100 text-brand-800 flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ substr($u->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <strong class="text-slate-900 block font-bangla">{{ $u->name }}</strong>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $u->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full uppercase font-bold text-[10px] {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($u->role === 'expert' ? 'bg-blue-100 text-blue-800' : ($u->role === 'farmer' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800')) }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-slate-800 block">{{ $u->phone ?? 'N/A' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $u->district ?? 'N/A' }}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-600">
                                @if($u->isExpert())
                                    <strong class="text-slate-800 block text-[11px]">{{ $u->expert_title }}</strong>
                                    <span class="text-[10px] text-slate-400">{{ $u->expert_organization }}</span>
                                @else
                                    <span class="font-mono text-[11px]">{{ $u->nid ?? 'NID N/A' }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center text-slate-500">
                                {{ $u->created_at->format('d M, Y') }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-check text-[8px] mr-0.5"></i> সচল
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 font-bangla">
                                কোনো ব্যবহারকারী পাওয়া যায়নি।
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
