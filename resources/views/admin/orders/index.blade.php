@extends('layouts.app')

@section('title', __('অর্ডার ব্যবস্থাপনা') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="river" focus="50% 70%" :title="__('অর্ডার ব্যবস্থাপনা')"
    :subtitle="__('ফসলের ডেলিভারি কৃষক আপডেট করেন; বীজ, সার ও সরঞ্জামের ডেলিভারি এখান থেকে আপডেট করুন।')">
    <div class="flex gap-1 bg-white p-1 rounded-2xl border border-slate-200 text-xs font-bangla">
    <a href="{{ route('admin.orders') }}" class="px-3 py-1.5 rounded-xl font-bold {{ request('type') ? 'text-slate-600' : 'gradient-green text-white' }}">{{ __('সব অর্ডার') }}</a>
    <a href="{{ route('admin.orders', ['type' => 'supply']) }}" class="px-3 py-1.5 rounded-xl font-bold {{ request('type') === 'supply' ? 'gradient-green text-white' : 'text-slate-600' }}">{{ __('উপকরণের অর্ডার') }}</a>
</div>
</x-page-hero>
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    @forelse($orders as $order)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 space-y-4 text-xs">
            <div class="flex flex-col sm:flex-row justify-between gap-3">
                <div>
                    <a href="{{ route('order.tracking', $order->id) }}" class="font-mono font-bold text-sm text-brand-800 hover:underline">{{ $order->order_number }}</a>
                    <span class="text-slate-500 block">{{ $order->created_at->format('d M, Y h:i A') }}</span>
                    <span class="text-slate-700 block font-bangla">{{ $order->shipping_name }} • {{ $order->shipping_phone }} • {{ $order->shipping_address }}, {{ $order->shipping_district }}</span>
                </div>
                <div class="sm:text-right space-y-1">
                    <strong class="text-base font-black text-slate-900 block">৳{{ number_format($order->grand_total, 2) }}</strong>
                    <span class="uppercase text-slate-500">{{ $order->payment_method }}</span>
                    {{ __('পেমেন্ট') }}: <x-status-badge :status="$order->payment_status" />
                    {{ __('অবস্থা') }}: <x-status-badge :status="$order->order_status" />
                </div>
            </div>
            <div class="divide-y divide-slate-100 border-t border-slate-100">
                @foreach($order->items as $item)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <strong class="text-slate-900 font-bangla">{{ $item->item_name }}</strong>
                            <span class="text-slate-500 block font-bangla">{{ $item->quantity }} {{ __($item->unit) }} × ৳{{ number_format($item->unit_price, 2) }}
                                • {{ $item->item_type === 'supply' ? __('কৃষি উপকরণ') : __('কৃষক') . ': ' . ($item->farmer->name ?? '-') }}</span>
                        </div>
                        @php $next = ['pending' => 'confirmed', 'confirmed' => 'shipped', 'shipped' => 'delivered'][$item->item_status] ?? null; @endphp
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$item->item_status" />
                            @if($item->item_type === 'supply' && $next)
                                <form method="POST" action="{{ route('admin.order-items.status', $item->id) }}">
                                    @csrf
                                    <input type="hidden" name="item_status" value="{{ $next }}">
                                    <button type="submit" class="px-3 py-1.5 rounded-xl gradient-green text-white font-bold font-bangla">{{ __($next) }} <i class="fa-solid fa-arrow-right text-xs ml-0.5"></i></button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <p class="text-center py-16 bg-white rounded-3xl border border-slate-200 text-slate-500 font-bangla">{{ __('কোনো অর্ডার নেই।') }}</p>
    @endforelse

    {{ $orders->links() }}
</div>
@endsection
