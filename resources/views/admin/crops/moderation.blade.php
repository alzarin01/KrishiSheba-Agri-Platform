@extends('layouts.app')

@section('title', 'ফসল মডারেশন কিউ - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="pb-6 border-b border-slate-200">
        <h1 class="text-3xl font-black text-slate-900 font-bangla">ফসল অনুমোদন ও মডারেশন কিউ</h1>
        <p class="text-xs text-slate-500 font-bangla">কৃষকদের তালিকাভুক্ত ফসল পর্যবেক্ষণ করুন, গুণগত মান যাচাই করে অনুমোদন বা প্রত্যাখ্যান করুন</p>
    </div>

    <!-- Status Tabs -->
    <div class="flex gap-2">
        <a href="{{ route('admin.crops.moderation', ['status' => 'pending']) }}" 
           class="px-5 py-2.5 rounded-2xl text-xs font-bold transition flex items-center gap-2 {{ $status === 'pending' ? 'gradient-green text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }} font-bangla">
            <i class="fa-solid fa-clock"></i>
            <span>অনুমোদন অপেক্ষায় ({{ $pendingCount }})</span>
        </a>
        <a href="{{ route('admin.crops.moderation', ['status' => 'approved']) }}" 
           class="px-5 py-2.5 rounded-2xl text-xs font-bold transition flex items-center gap-2 {{ $status === 'approved' ? 'gradient-green text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }} font-bangla">
            <i class="fa-solid fa-check"></i>
            <span>অনুমোদিত ফসল ({{ $approvedCount }})</span>
        </a>
        <a href="{{ route('admin.crops.moderation', ['status' => 'rejected']) }}" 
           class="px-5 py-2.5 rounded-2xl text-xs font-bold transition flex items-center gap-2 {{ $status === 'rejected' ? 'gradient-green text-white shadow-md' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }} font-bangla">
            <i class="fa-solid fa-xmark"></i>
            <span>প্রত্যাখ্যাত ফসল ({{ $rejectedCount }})</span>
        </a>
    </div>

    <!-- Crops Moderation Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">ছবি ও ফসল</th>
                        <th class="py-4 px-6 font-bangla">কৃষকের নাম ও জেলা</th>
                        <th class="py-4 px-6 font-bangla text-right">নির্ধারিত দর</th>
                        <th class="py-4 px-6 font-bangla text-right">মজুদ</th>
                        <th class="py-4 px-6 font-bangla text-center">বর্তমান অবস্থা</th>
                        <th class="py-4 px-6 font-bangla text-right">অ্যাডমিন অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($crops as $crop)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                        @if($crop->image_url)
                                            <img src="{{ $crop->image_url }}" alt="{{ $crop->name_en }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full gradient-green flex items-center justify-center text-white">
                                                <i class="fa-solid fa-seedling"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <strong class="text-slate-900 block font-bangla text-sm">{{ $crop->name_bn }}</strong>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $crop->name_en }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-bangla">
                                <strong class="text-slate-800 block">{{ $crop->farmer->name }}</strong>
                                <span class="text-slate-500">{{ $crop->district }} • {{ $crop->farmer->phone }}</span>
                            </td>
                            <td class="py-4 px-6 text-right font-black text-brand-700 text-sm">
                                ৳{{ number_format($crop->price, 0) }} <span class="text-[10px] text-slate-400 font-normal">/{{ $crop->unit }}</span>
                            </td>
                            <td class="py-4 px-6 text-right font-bold text-slate-800">
                                {{ $crop->stock }} {{ $crop->unit }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $crop->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($crop->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $crop->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($crop->status !== 'approved')
                                        <form method="POST" action="{{ route('admin.crops.approve', $crop->id) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm font-bangla">
                                                <i class="fa-solid fa-check mr-1"></i> অনুমোদন
                                            </button>
                                        </form>
                                    @endif

                                    @if($crop->status !== 'rejected')
                                        <form method="POST" action="{{ route('admin.crops.reject', $crop->id) }}" onsubmit="const r = prompt('প্রত্যাখ্যানের কারণ লিখুন:'); if(!r) return false; this.querySelector('input[name=admin_notes]').value = r; return true;">
                                            @csrf
                                            <input type="hidden" name="admin_notes" value="">
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 font-bold text-xs font-bangla">
                                                <i class="fa-solid fa-xmark mr-1"></i> প্রত্যাখ্যান
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 font-bangla">
                                এই ক্যাটাগরিতে কোনো ফসল নেই।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $crops->links() }}
    </div>
</div>
@endsection
