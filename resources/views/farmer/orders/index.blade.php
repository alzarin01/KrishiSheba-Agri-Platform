@extends('layouts.app')

@section('title', __('আগত অর্ডারসমূহ') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="jute-cart" focus="50% 60%" :title="__('আগত অর্ডারসমূহ')"
    :subtitle="__('ভোক্তারা আপনার যেসকল ফসল ক্রয় করেছেন তার তালিকা ও ডেলিভারি স্ট্যাটাস আপডেট করুন')" />
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">{{ __('অর্ডার নং ও তারিখ') }}</th>
                        <th class="py-4 px-6 font-bangla">{{ __('ফসলের বিবরণ') }}</th>
                        <th class="py-4 px-6 font-bangla">{{ __('ক্রেতার তথ্য ও ঠিকানা') }}</th>
                        <th class="py-4 px-6 font-bangla text-right">{{ __('মূল্য ও পেমেন্ট') }}</th>
                        <th class="py-4 px-6 font-bangla text-center">{{ __('ডেলিভারি স্ট্যাটাস') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($orderItems as $item)
                        @php $order = $item->order; @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <strong class="text-brand-800 font-mono text-xs block">{{ $order->order_number }}</strong>
                                <span class="text-[10px] text-slate-400">{{ $order->created_at->format('d M, Y h:i A') }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-4 min-w-[14rem]"><img src="{{ $item->photo_url }}" alt="" loading="lazy" class="w-16 h-16 rounded-2xl object-cover shrink-0"><div>
                                <strong class="text-slate-900 font-bangla text-base block">{{ $item->item_name }}</strong>
                                <span class="text-xs text-slate-500">{{ $item->quantity + 0 }} {{ __($item->unit) }} × ৳{{ number_format($item->unit_price, 0) }}</span></div></div>
                            </td>
                            <td class="py-4 px-6 font-bangla">
                                <strong class="text-slate-800 block">{{ $order->shipping_name }}</strong>
                                <span class="text-slate-500 block"><i class="fa-solid fa-phone text-slate-400 mr-1"></i> {{ $order->shipping_phone }}</span>
                                <span class="text-[11px] text-slate-400 block"><i class="fa-solid fa-location-dot text-slate-400 mr-1"></i> {{ $order->shipping_address }}, {{ $order->shipping_district }}</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <strong class="text-brand-700 font-black text-sm block">৳{{ number_format($item->subtotal, 0) }}</strong>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->payment_method }} ({{ __($order->payment_status) }})
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @php
                                    $itemStatus = $item->item_status ?: 'pending';
                                    $ranks = ['pending' => 1, 'confirmed' => 2, 'shipped' => 3, 'delivered' => 4];
                                    $currentRank = $ranks[$itemStatus] ?? 1;
                                    $isLocked = in_array($itemStatus, ['delivered', 'cancelled']);
                                @endphp
                                @if($isLocked)
                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase {{ $itemStatus === 'delivered' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ __($itemStatus) }}
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('farmer.order-items.status', $item->id) }}" class="inline-flex items-center gap-1">
                                        @csrf
                                        <select name="item_status" onchange="this.form.submit()" class="px-2.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-slate-50 focus:ring-2 focus:ring-brand-500">
                                            <option value="pending" {{ $itemStatus === 'pending' ? 'selected' : '' }} {{ $currentRank > 1 ? 'disabled' : '' }}>{{ __('Pending') }}</option>
                                            <option value="confirmed" {{ $itemStatus === 'confirmed' ? 'selected' : '' }} {{ $currentRank > 2 ? 'disabled' : '' }}>{{ __('Confirmed') }}</option>
                                            <option value="shipped" {{ $itemStatus === 'shipped' ? 'selected' : '' }} {{ $currentRank > 3 ? 'disabled' : '' }}>{{ __('Shipped') }}</option>
                                            <option value="delivered" {{ $itemStatus === 'delivered' ? 'selected' : '' }}>{{ __('Delivered') }}</option>
                                        </select>
                                    </form>
                                @endif
                                <span class="text-[10px] text-slate-400 block mt-1">
                                    {{ __('Order #') }}: {{ __($order->order_status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-slate-400 font-bangla">
                                {{ __('এখনো কোনো অর্ডার আসেনি।') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $orderItems->links() }}
    </div>
</div>
@endsection
