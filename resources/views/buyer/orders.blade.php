@extends('layouts.app')

@section('title', __('My Orders') . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="pb-6 border-b border-slate-200">
        <h1 class="text-3xl font-black text-slate-900 font-bangla">{{ __('My Orders') }}</h1>
        <p class="text-xs text-slate-500 font-bangla">আপনার সকল অর্ডারের তালিকা ও ডেলিভারি অগ্রগতি ট্র্যাক করুন</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">{{ __('Order #') }}</th>
                        <th class="py-4 px-6 font-bangla">{{ __('Date') }}</th>
                        <th class="py-4 px-6 font-bangla">পণ্যসমূহ</th>
                        <th class="py-4 px-6 font-bangla text-right">{{ __('Grand Total') }}</th>
                        <th class="py-4 px-6 font-bangla text-center">{{ __('Status') }}</th>
                        <th class="py-4 px-6 font-bangla text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($orders as $ord)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-mono font-bold text-brand-800">
                                {{ $ord->order_number }}
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $ord->created_at->format('d M, Y h:i A') }}
                            </td>
                            <td class="py-4 px-6 font-bangla">
                                {{ $ord->items->count() }} টি পণ্য
                                <span class="text-[10px] text-slate-400 block truncate max-w-xs">
                                    {{ $ord->items->pluck('item_name')->join(', ') }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right font-black text-brand-700 text-sm">
                                ৳{{ number_format($ord->grand_total, 2) }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $ord->order_status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($ord->order_status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-brand-50 text-brand-700') }}">
                                    {{ __($ord->order_status) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('order.tracking', $ord->id) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-brand-50 hover:text-brand-700 font-bold text-xs transition font-bangla">
                                    {{ __('Track Order') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 font-bangla">
                                আপনি এখনো কোনো অর্ডার করেননি।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
