@extends('layouts.app')

@section('title', 'পেমেন্ট ও ট্রানজেকশন লগ - KrishiSheba Admin')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="pb-6 border-b border-slate-200">
        <h1 class="text-3xl font-black text-slate-900 font-bangla">পেমেন্ট ও লেনদেন অডিট লগ</h1>
        <p class="text-xs text-slate-500 font-bangla">৭ দিনের পরামর্শ সাবস্ক্রিপশন ও ফসল অর্ডারের সকল বিকাশ/নগদ TrxID নিরীক্ষণ করুন</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">তারিখ ও সময়</th>
                        <th class="py-4 px-6 font-bangla">ব্যবহারকারী</th>
                        <th class="py-4 px-6 font-bangla">লেনদেনের উদ্দেশ্য</th>
                        <th class="py-4 px-6 font-bangla font-mono">Transaction ID (TrxID)</th>
                        <th class="py-4 px-6 font-bangla text-right">টাকার পরিমাণ</th>
                        <th class="py-4 px-6 font-bangla text-center">অবস্থা</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($payments as $pay)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 text-slate-500">
                                {{ $pay->created_at->format('d M, Y h:i A') }}
                            </td>
                            <td class="py-4 px-6 font-bangla">
                                <strong class="text-slate-900 block">{{ $pay->user ? $pay->user->name : 'Unknown' }}</strong>
                                <span class="text-slate-400 text-[10px]">{{ $pay->sender_phone }}</span>
                            </td>
                            <td class="py-4 px-6">
                                @if($pay->purpose === 'consultation_pass')
                                    <span class="inline-flex items-center gap-1 font-bold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded text-[10px] font-bangla">
                                        <i class="fa-solid fa-id-card"></i> ৭ দিনের পরামর্শ পাস
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 font-bold text-blue-800 bg-blue-100 px-2 py-0.5 rounded text-[10px] font-bangla">
                                        <i class="fa-solid fa-box"></i> অর্ডার পেমেন্ট
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-mono font-bold text-slate-800">
                                <span class="uppercase text-brand-800">{{ $pay->payment_method }}:</span> {{ $pay->trx_id }}
                            </td>
                            <td class="py-4 px-6 text-right font-black text-brand-700 text-sm">
                                ৳{{ number_format($pay->amount, 2) }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                    {{ $pay->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 font-bangla">
                                কোনো লেনদেন রেকর্ড পাওয়া যায়নি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $payments->links() }}
    </div>
</div>
@endsection
