@extends('layouts.app')

@section('title', __('Checkout') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="mustard-cart" focus="60% 70%" :title="__('Checkout')"
    :subtitle="app()->getLocale() === 'bn' ? 'ডেলিভারি ঠিকানা ও মূল্য পরিশোধের মাধ্যম নির্বাচন করুন' : 'Provide delivery address and select payment method'" />
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <form method="POST" action="{{ route('checkout.process') }}" x-data="{ paymentMethod: @js(old('payment_method', $gatewayEnabled ? 'online' : 'cod')) }">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Left: Delivery & Payment Details -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- Shipping Address Card -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                    <h3 class="text-xl font-bold text-slate-900 pb-3 border-b-2 border-dashed border-brand-700/25 flex items-center gap-2 font-bangla">
                        <i class="fa-solid fa-truck-ramp-box text-brand-600"></i>
                        <span>{{ app()->getLocale() === 'bn' ? 'ডেলিভারি ঠিকানা ও প্রাপকের তথ্য' : 'Delivery & Recipient Information' }}</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('প্রাপকের নাম') }} *</label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('যোগাযোগের মোবাইল নম্বর') }} *</label>
                            <input type="text" name="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('District') }} *</label>
                            <select name="shipping_district" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                                <x-district-options :selected="old('shipping_district', $user->district)" />
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('বিস্তারিত ঠিকানা (বাড়ি/রোড/থানা)') }} *</label>
                            <input type="text" name="shipping_address" value="{{ old('shipping_address', $user->address) }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">{{ __('ডেলিভারি নোট বা বিশেষ নির্দেশনা (ঐচ্ছিক)') }}</label>
                        <textarea name="notes" rows="2" placeholder="{{ __('যেমন: সকাল ১০টার মধ্যে ডেলিভারি দিন...') }}"
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Payment Method Card -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-4">
                    <h3 class="text-xl font-bold text-slate-900 pb-3 border-b-2 border-dashed border-brand-700/25 flex items-center gap-2 font-bangla">
                        <i class="fa-solid fa-credit-card text-brand-600"></i>
                        <span>{{ app()->getLocale() === 'bn' ? 'মূল্য পরিশোধ পদ্ধতি' : 'Select Payment Method' }}</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @if($gatewayEnabled)
                            <label class="p-4 rounded-2xl border-2 cursor-pointer transition flex flex-col justify-between sm:col-span-3"
                                   :class="paymentMethod === 'online' ? 'border-brand-600 bg-brand-50/60 shadow-sm' : 'border-slate-200 hover:border-slate-300'">
                                <input type="radio" name="payment_method" value="online" x-model="paymentMethod" class="sr-only">
                                <span class="text-xs font-bold block text-slate-900 font-bangla"><i class="fa-solid fa-shield-halved text-brand-600 mr-1"></i> {{ __('অনলাইন পেমেন্ট (SSLCommerz)') }}</span>
                                <span class="text-[10px] text-slate-500 font-bangla">{{ __('বিকাশ, নগদ, রকেট বা কার্ড; পেমেন্ট সাথে সাথে যাচাই হয়') }}</span>
                            </label>
                        @endif

                        <!-- COD -->
                        <label class="p-4 rounded-2xl border-2 cursor-pointer transition flex flex-col justify-between"
                               :class="paymentMethod === 'cod' ? 'border-brand-600 bg-brand-50/60 shadow-sm' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="sr-only">
                            <div class="flex items-center justify-between mb-2">
                                <i class="fa-solid fa-hand-holding-dollar text-2xl text-emerald-600"></i>
                                <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center" :class="paymentMethod === 'cod' ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-300'"></span>
                            </div>
                            <div>
                                <span class="text-xs font-bold block text-slate-900 font-bangla">{{ __('Cash on Delivery') }}</span>
                                <span class="text-[10px] text-slate-500">{{ __('পণ্য হাতে পেয়ে মূল্য পরিশোধ') }}</span>
                            </div>
                        </label>

                        <!-- bKash -->
                        <label class="p-4 rounded-2xl border-2 cursor-pointer transition flex flex-col justify-between"
                               :class="paymentMethod === 'bkash' ? 'border-pink-500 bg-pink-50/50 shadow-sm' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="payment_method" value="bkash" x-model="paymentMethod" class="sr-only">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-black text-pink-600 uppercase tracking-widest bg-pink-100 px-2 py-0.5 rounded">bKash</span>
                                <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center" :class="paymentMethod === 'bkash' ? 'border-pink-600 bg-pink-600 text-white' : 'border-slate-300'"></span>
                            </div>
                            <div>
                                <span class="text-xs font-bold block text-slate-900">{{ __('বিকাশ অনলাইন পেমেন্ট') }}</span>
                                <span class="text-[10px] text-slate-500">{{ __('মার্চেন্ট নম্বরে তাৎক্ষণিক পরিশোধ') }}</span>
                            </div>
                        </label>

                        <!-- Nagad -->
                        <label class="p-4 rounded-2xl border-2 cursor-pointer transition flex flex-col justify-between"
                               :class="paymentMethod === 'nagad' ? 'border-orange-500 bg-orange-50/50 shadow-sm' : 'border-slate-200 hover:border-slate-300'">
                            <input type="radio" name="payment_method" value="nagad" x-model="paymentMethod" class="sr-only">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-black text-orange-600 uppercase tracking-widest bg-orange-100 px-2 py-0.5 rounded">Nagad</span>
                                <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center" :class="paymentMethod === 'nagad' ? 'border-orange-600 bg-orange-600 text-white' : 'border-slate-300'"></span>
                            </div>
                            <div>
                                <span class="text-xs font-bold block text-slate-900">{{ __('নগদ অনলাইন পেমেন্ট') }}</span>
                                <span class="text-[10px] text-slate-500">{{ __('নগদ অ্যাপ বা ইউএসএসডি') }}</span>
                            </div>
                        </label>
                    </div>

                    <!-- Online Payment Gateway Simulator Input -->
                    <div x-show="paymentMethod === 'bkash' || paymentMethod === 'nagad'" x-cloak
                         class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        @if(config('services.merchant_number'))
                        <div class="flex items-center justify-between text-xs font-bangla text-slate-700">
                            <span>{{ __('কৃষিসেবা মার্চেন্ট নম্বর') }}: <strong class="text-brand-700 font-mono text-sm">{{ config('services.merchant_number') }}</strong></span>
                            <span class="text-slate-400">Merchant Payment</span>
                        </div>
                        @else
                        <x-demo-payment />
                        @endif
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1 font-bangla">{{ __('Enter Transaction ID') }} (TrxID) *</label>
                            <div class="flex gap-2">
                                <input type="text" name="trx_id" id="checkout_trx_id" value="{{ old('trx_id') }}" :required="paymentMethod === 'bkash' || paymentMethod === 'nagad'" placeholder="{{ __('যেমন: BKASH-9X82QM01...') }}"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono uppercase focus:ring-2 focus:ring-brand-500">
                                <button type="button" onclick="autoGenerateTrxId()" class="px-3 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold whitespace-nowrap">
                                    <i class="fa-solid fa-leaf mr-1"></i> {{ __('ডেমো TrxID') }}
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">{{ __('প্রকল্প মূল্যায়নে টেস্ট করার জন্য \'ডেমো TrxID\' বাটনে ক্লিক করতে পারেন।') }}</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-4">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-4 sticky top-28">
                    <h3 class="text-xl font-bold text-slate-900 pb-3 border-b-2 border-dashed border-brand-700/25 font-bangla">
                        {{ __('Order Summary') }} ({{ $cartItems->count() }} {{ __('টি পণ্য') }})
                    </h3>

                    <div class="max-h-60 overflow-y-auto space-y-2.5 pr-1 divide-y divide-slate-100">
                        @foreach($cartItems as $item)
                            <div class="pt-2 flex justify-between items-center text-xs">
                                <div>
                                    <p class="font-bold text-slate-800 font-bangla">
                                        {{ $item->item_type === 'crop' && $item->product ? (app()->getLocale() === 'bn' ? $item->product->name_bn : $item->product->name_en) : ($item->supply ? (app()->getLocale() === 'bn' ? $item->supply->name_bn : $item->supply->name_en) : '') }}
                                    </p>
                                    <span class="text-slate-400">{{ $item->quantity }} x ৳{{ $item->item_type === 'crop' && $item->product ? $item->product->price : ($item->supply ? $item->supply->price : 0) }}</span>
                                </div>
                                <span class="font-bold text-slate-900">৳{{ number_format($item->getSubtotal(), 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-2 text-xs pt-3 border-t border-slate-100">
                        <div class="flex justify-between text-slate-600">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="font-bold text-slate-900">৳{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>{{ __('Delivery Fee') }}</span>
                            <span class="font-bold text-slate-900">৳{{ number_format($deliveryFee, 2) }}</span>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex justify-between text-sm">
                            <span class="font-black text-slate-900 font-bangla">{{ __('Payable Amount') }}</span>
                            <span class="font-black text-brand-700 text-xl">৳{{ number_format($grandTotal, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-mustard w-full py-4 rounded-2xl font-bold text-lg font-bangla">
                        <i class="fa-solid fa-lock mr-1.5"></i> {{ __('Place Order') }} (৳{{ number_format($grandTotal, 0) }})
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function autoGenerateTrxId() {
        const rand = Math.random().toString(36).substring(2, 10).toUpperCase();
        document.getElementById('checkout_trx_id').value = 'BKASH-' + rand;
    }
</script>
@endsection
