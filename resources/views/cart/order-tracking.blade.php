@extends('layouts.app')

@section('title', __('Track Order') . ' #' . $order->order_number . ' - KrishiSheba')

@section('content')
<x-page-hero scene="jute-cart" focus="50% 60%" :title="app()->getLocale() === 'bn' ? 'অর্ডার ট্র্যাকিং ও বিস্তারিত' : 'Order Tracking & Status'"
    :note="__('Order #') . ': ' . $order->order_number" :subtitle="__('অর্ডার গ্রহণের সময়') . ': ' . $order->created_at->format('d M, Y h:i A')">
                @if($order->canBeCancelled() && (auth()->id() === $order->buyer_id || auth()->user()->isAdmin()))
                    <form method="POST" action="{{ route('order.cancel', $order->id) }}" onsubmit="return confirm(@js(__('আপনি কি নিশ্চিত যে এই অর্ডারটি বাতিল করতে চান?')))">
                        @csrf
                        <button type="submit" class="btn-glass px-5 py-3 rounded-2xl font-bold">
                            <i class="fa-solid fa-ban mr-1"></i> {{ app()->getLocale() === 'bn' ? 'অর্ডার বাতিল করুন' : 'Cancel Order' }}
                        </button>
                    </form>
                @endif
</x-page-hero>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-10 pb-10 font-bangla">
    <div class="glass rounded-[2rem] p-6 sm:p-10 space-y-8 reveal">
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
                    <i class="fa-solid fa-circle-xmark mr-1"></i> {{ __('এই অর্ডারটি বাতিল করা হয়েছে।') }}
                </div>
            @else
            <div class="text-center mb-8"><p class="text-slate-700">{{ __('Status') }}</p><strong class="text-2xl text-brand-800">{{ __($order->order_status) }}</strong></div>
            <div class="journey">
                <div class="soil"><span class="grow-bar" style="width: {{ $currentWeight * 25 - 12.5 + ($currentWeight === 4 ? 12.5 : 0) }}%"></span></div>
                @foreach([['sprout', 'Pending', 'অর্ডার জমা হয়েছে'], ['young', 'Confirmed', 'কৃষক প্রস্তুত করছেন'], ['ripe', 'Shipped', 'ডেলিভারিতে চলমান'], ['sheaf', 'Delivered', 'সফলভাবে পৌঁছেছে']] as [$stage, $label, $note])
                    <div class="step {{ $currentWeight > $loop->index ? '' : 'later' }}" @if($currentWeight === $loop->iteration) aria-current="step" @endif>
                        <x-growth :stage="$stage" />
                        <p><strong class="{{ $currentWeight > $loop->index ? 'text-brand-900' : 'text-slate-600' }}">{{ __($label) }}</strong><span class="hidden sm:block text-xs text-slate-600">{{ __($note) }}</span></p>
                    </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Order Items Breakdown -->
        <div>
            <h3 class="text-xl font-bold text-slate-900 mb-4">{{ __('ক্রয়কৃত পণ্যসমূহ ও পৃথক ডেলিভারি অবস্থা') }}</h3>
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
                    <div class="p-4 bg-slate-50 flex flex-col sm:flex-row sm:items-center gap-4">
                        <img src="{{ $item->photo_url }}" alt="" class="w-16 h-16 rounded-2xl object-cover shrink-0">
                        <div class="flex-1">
                            <span class="text-base font-bold text-slate-900">{{ $item->item_name }}</span>
                            @if($item->farmer)
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ __('কৃষক') }}: {{ $item->farmer->name }} ({{ __($item->farmer->district) }})</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-4 sm:text-right">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $badgeClass }}">
                                {{ __($itemStatus) }}
                            </span>
                            <div>
                                <span class="text-xs text-slate-500">{{ $item->quantity + 0 }} {{ __($item->unit) }} × ৳{{ number_format($item->unit_price, 2) }}</span>
                                <strong class="text-base text-brand-800 block">৳{{ number_format($item->subtotal, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Summary & Recipient Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-100 text-xs">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                <span class="font-bold text-lg text-slate-900 block mb-1">{{ __('ডেলিভারি ঠিকানা') }}</span>
                <p><strong>{{ __('প্রাপক') }}:</strong> {{ $order->shipping_name }}</p>
                <p><strong>{{ __('মোবাইল') }}:</strong> {{ $order->shipping_phone }}</p>
                <p><strong>{{ __('জেলা') }}:</strong> {{ $order->shipping_district }}</p>
                <p><strong>{{ __('ঠিকানা') }}:</strong> {{ $order->shipping_address }}</p>
                @if($order->notes)
                    <p class="text-slate-500 italic">"{{ $order->notes }}"</p>
                @endif
            </div>

            <div class="p-4 rounded-2xl bg-brand-50/70 border border-brand-200/80 space-y-2">
                <span class="font-bold text-lg text-slate-900 block mb-1">{{ __('পেমেন্ট বিবরণ') }}</span>
                <div class="flex justify-between">
                    <span>{{ __('পেমেন্ট মাধ্যম') }}:</span>
                    <strong class="uppercase font-bold text-slate-800">{{ $order->payment_method }}</strong>
                </div>
                <div class="flex justify-between">
                    <span>{{ __('পেমেন্ট অবস্থা') }}:</span>
                    <strong class="uppercase font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ __($order->payment_status) }}
                    </strong>
                </div>
                @if($order->trx_id)
                    <div class="flex justify-between">
                        <span>Transaction ID:</span>
                        <strong class="font-mono text-slate-800">{{ $order->trx_id }}</strong>
                    </div>
                @endif
                @if($order->payment_status === 'pending')
                    <p class="text-amber-800 font-bangla">{{ __('আপনার TrxID প্রশাসক যাচাই করছেন।') }}</p>
                @elseif($order->payment_status === 'refund_due')
                    <p class="text-red-700 font-bangla">{{ __('অর্ডার বাতিল হয়েছে, টাকা ফেরত দেওয়া হবে।') }}</p>
                @endif
                <div class="pt-2 border-t border-brand-200 flex justify-between text-sm font-bold">
                    <span>{{ __('সর্বমোট পরিশোধ') }}:</span>
                    <span class="text-brand-800 font-black">৳{{ number_format($order->grand_total, 2) }}</span>
                </div>
                @if($gatewayEnabled && $order->payment_status === 'unpaid' && $order->order_status !== 'cancelled' && auth()->id() === $order->buyer_id)
                    <form method="POST" action="{{ route('order.pay', $order->id) }}">
                        @csrf
                        <button type="submit" class="w-full mt-2 py-2.5 rounded-xl gradient-green text-white font-bold font-bangla">
                            <i class="fa-solid fa-lock mr-1"></i> {{ __('এখনই অনলাইনে পরিশোধ করুন') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="text-center pt-4">
            <a href="{{ route('marketplace.index') }}" class="gradient-green inline-block px-6 py-3 rounded-2xl text-white font-bold">
                <i class="fa-solid fa-arrow-left mr-1"></i> {{ __('Marketplace') }}
            </a>
        </div>
    </div>
</div>
@endsection
