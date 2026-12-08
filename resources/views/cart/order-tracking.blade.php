@extends('layouts.app')

@section('title', __('Track Order') . ' #' . $order->order_number . ' - KrishiSheba')

@section('content')
<div class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-100 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full">
                    {{ __('Order #') }}: {{ $order->order_number }}
                </span>
                <h1 class="text-2xl font-black text-slate-900 mt-2 font-bangla">
                    {{ app()->getLocale() === 'bn' ? 'অর্ডার ট্র্যাকিং ও বিস্তারিত' : 'Order Tracking & Status' }}
                </h1>
                <p class="text-xs text-slate-400">অর্ডার গ্রহণের সময়: {{ $order->created_at->format('d M, Y h:i A') }}</p>
            </div>
            <div class="text-right flex flex-col items-end gap-2">
                <div>
                    <span class="text-xs text-slate-400 block">{{ __('Status') }}</span>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $order->order_status === 'delivered' ? 'bg-emerald-100 text-emerald-800' : ($order->order_status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-brand-100 text-brand-800') }}">
                        {{ __($order->order_status) }}
                    </span>
                </div>
                @if($order->canBeCancelled() && (auth()->id() === $order->buyer_id || auth()->user()->isAdmin()))
                    <form method="POST" action="{{ route('order.cancel', $order->id) }}" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই অর্ডারটি বাতিল করতে চান?')">
                        @csrf
                        <button type="submit" class="px-3 py-1 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold border border-red-200 transition">
                            <i class="fa-solid fa-ban mr-1"></i> {{ app()->getLocale() === 'bn' ? 'অর্ডার বাতিল করুন' : 'Cancel Order' }}
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- 4-Step Progress Tracker Bar (from CSE412 Section 3.2 Feature 6) -->
        <div class="py-4">
            @php
                $statusWeights = [
                    'cancelled' => 0,
                    'pending' => 1,
                    'partially_confirmed' => 2,
                    'confirmed' => 2,
                    'partially_shipped' => 3,
                    'shipped' => 3,
                    'partially_delivered' => 3,
                    'delivered' => 4,
                ];
                $currentWeight = $statusWeights[$order->order_status] ?? 1;
            @endphp
            @if($order->order_status === 'cancelled')
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs font-bold text-center font-bangla">
                    <i class="fa-solid fa-circle-xmark mr-1"></i> এই অর্ডারটি বাতিল করা হয়েছে।
                </div>
            @else
            <div class="grid grid-cols-4 relative">
                <!-- Step 1: Pending -->
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentWeight >= 1 ? 'bg-brand-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <span class="text-xs font-bold mt-2 block font-bangla {{ $currentWeight >= 1 ? 'text-brand-900' : 'text-slate-400' }}">{{ __('Pending') }}</span>
                    <span class="text-[10px] text-slate-400 hidden sm:block">অর্ডার জমা হয়েছে</span>
                </div>

                <!-- Step 2: Confirmed -->
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentWeight >= 2 ? 'bg-brand-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                        <i class="fa-solid fa-box-check"></i>
                    </div>
                    <span class="text-xs font-bold mt-2 block font-bangla {{ $currentWeight >= 2 ? 'text-brand-900' : 'text-slate-400' }}">{{ __('Confirmed') }}</span>
                    <span class="text-[10px] text-slate-400 hidden sm:block">কৃষক প্রস্তুত করছেন</span>
                </div>

                <!-- Step 3: Shipped -->
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentWeight >= 3 ? 'bg-brand-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <span class="text-xs font-bold mt-2 block font-bangla {{ $currentWeight >= 3 ? 'text-brand-900' : 'text-slate-400' }}">{{ __('Shipped') }}</span>
                    <span class="text-[10px] text-slate-400 hidden sm:block">ডেলিভারিতে চলমান</span>
                </div>

                <!-- Step 4: Delivered -->
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center font-bold text-sm shadow-sm transition {{ $currentWeight >= 4 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                        <i class="fa-solid fa-house-chimney-check"></i>
                    </div>
                    <span class="text-xs font-bold mt-2 block font-bangla {{ $currentWeight >= 4 ? 'text-emerald-900' : 'text-slate-400' }}">{{ __('Delivered') }}</span>
                    <span class="text-[10px] text-slate-400 hidden sm:block">সফলভাবে পৌঁছেছে</span>
                </div>
            </div>
            @endif
        </div>

        <!-- Order Items Breakdown -->
        <div>
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-3">ক্রয়কৃত পণ্যসমূহ ও পৃথক ডেলিভারি অবস্থা</h3>
            <div class="divide-y divide-slate-100 border border-slate-100 rounded-2xl overflow-hidden">
                @foreach($order->items as $item)
                    @php
                        $itemStatus = $item->item_status ?: 'pending';
                        $badgeClass = match($itemStatus) {
                            'delivered' => 'bg-emerald-100 text-emerald-800',
                            'shipped' => 'bg-blue-100 text-blue-800',
                            'confirmed' => 'bg-brand-100 text-brand-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            default => 'bg-amber-100 text-amber-800',
                        };
                    @endphp
                    <div class="p-4 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-brand-700 bg-brand-100 px-2 py-0.5 rounded mr-2">{{ $item->item_type }}</span>
                            <span class="text-xs font-bold text-slate-900">{{ $item->item_name }}</span>
                            @if($item->farmer)
                                <p class="text-[11px] text-slate-500 mt-0.5">কৃষক: {{ $item->farmer->name }} ({{ $item->farmer->district }})</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-4 sm:text-right">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $badgeClass }}">
                                {{ __($itemStatus) }}
                            </span>
                            <div>
                                <span class="text-xs text-slate-500">{{ $item->quantity }} {{ $item->unit }} x ৳{{ number_format($item->unit_price, 2) }}</span>
                                <strong class="text-xs text-brand-800 block">৳{{ number_format($item->subtotal, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Summary & Recipient Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100 text-xs">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                <span class="font-bold text-slate-700 uppercase block mb-1">ডেলিভারি ঠিকানা</span>
                <p><strong>প্রাপক:</strong> {{ $order->shipping_name }}</p>
                <p><strong>মোবাইল:</strong> {{ $order->shipping_phone }}</p>
                <p><strong>জেলা:</strong> {{ $order->shipping_district }}</p>
                <p><strong>ঠিকানা:</strong> {{ $order->shipping_address }}</p>
                @if($order->notes)
                    <p class="text-slate-500 italic">"{{ $order->notes }}"</p>
                @endif
            </div>

            <div class="p-4 rounded-2xl bg-brand-50/70 border border-brand-200/80 space-y-2">
                <span class="font-bold text-brand-900 uppercase block mb-1">পেমেন্ট বিবরণ</span>
                <div class="flex justify-between">
                    <span>পেমেন্ট মাধ্যম:</span>
                    <strong class="uppercase font-bold text-slate-800">{{ $order->payment_method }}</strong>
                </div>
                <div class="flex justify-between">
                    <span>পেমেন্ট অবস্থা:</span>
                    <strong class="uppercase font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $order->payment_status }}
                    </strong>
                </div>
                @if($order->trx_id)
                    <div class="flex justify-between">
                        <span>Transaction ID:</span>
                        <strong class="font-mono text-slate-800">{{ $order->trx_id }}</strong>
                    </div>
                @endif
                <div class="pt-2 border-t border-brand-200 flex justify-between text-sm font-bold">
                    <span>সর্বমোট পরিশোধ:</span>
                    <span class="text-brand-800 font-black">৳{{ number_format($order->grand_total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="text-center pt-4">
            <a href="{{ route('marketplace.index') }}" class="px-6 py-3 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-800 font-bold text-xs border border-brand-300 transition">
                &larr; {{ __('Marketplace') }}
            </a>
        </div>
    </div>
</div>
@endsection
