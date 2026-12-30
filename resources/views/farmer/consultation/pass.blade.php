@extends('layouts.app')

@section('title', __('৭ দিনের কৃষি পরামর্শ পাস') . ' - KrishiSheba')

@section('content')
@php $daysLeft = $farmer->hasActiveConsultation() ? $farmer->consultationDaysLeft() : 0; @endphp
<x-page-hero scene="farmers" focus="50% 62%" :title="__('৭ দিনের বিশেষজ্ঞ পরামর্শ পাস')"
    :subtitle="__('মাত্র ১০০ টাকায় পান দেশের শীর্ষ কৃষিবিদ ও উদ্ভিদ রোগতত্ত্ব বিশেষজ্ঞদের সার্বক্ষণিক প্রশ্নোত্তর ও সরাসরি চ্যাট সুবিধা')">
    <div class="glass-dark rounded-3xl p-5 w-72 max-w-full" aria-hidden="true">
        <div class="seedlings">@for($d = 0; $d < 7; $d++)<i class="fa-solid fa-seedling {{ $d < $daysLeft ? 'on' : '' }}" style="--i:{{ $d }}"></i>@endfor</div>
        <p class="mt-3 text-center font-bold">{{ $daysLeft }} {{ __('Days Left') }}</p>
    </div>
</x-page-hero>
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10 pb-10">
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm space-y-6">

        <!-- Current Pass Status Banner -->
        <div class="p-5 rounded-2xl {{ $farmer->hasActiveConsultation() ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-amber-50 border border-amber-200 text-amber-900' }} flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider block font-bangla">{{ __('বর্তমান পাসের অবস্থা') }}:</span>
                @if($farmer->hasActiveConsultation())
                    <strong class="text-base font-black font-bangla text-emerald-800 flex items-center gap-2 mt-0.5">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i> {{ __('আপনার পাস বর্তমানে সক্রিয় আছে') }}
                    </strong>
                    <p class="text-xs text-emerald-700 mt-0.5">
                        {{ __('মেয়াদ শেষ হবে') }}: {{ $farmer->session_expires_at->format('d M, Y h:i A') }} ({{ $farmer->consultationDaysLeft() }} {{ __('দিন বাকি') }})
                    </p>
                @else
                    <strong class="text-base font-black font-bangla text-amber-800 flex items-center gap-2 mt-0.5">
                        <i class="fa-solid fa-circle-exclamation text-amber-600"></i> {{ __('আপনার পরামর্শ পাস বর্তমানে নিষ্ক্রিয়') }}
                    </strong>
                    <p class="text-xs text-amber-700 mt-0.5">{{ __('নিচের ১০০ টাকা পেমেন্ট সম্পন্ন করে পাস সক্রিয় করুন।') }}</p>
                @endif
            </div>

            @if($farmer->hasActiveConsultation())
                <span class="px-3 py-1 rounded-full bg-emerald-200 text-emerald-900 font-black text-xs">
                    {{ __('সক্রিয়') }}
                </span>
            @endif
        </div>

        @if($gatewayEnabled)
            <form method="POST" action="{{ route('farmer.consultation.pass.online') }}">
                @csrf
                <button type="submit" class="w-full py-3.5 rounded-xl text-white font-bold text-sm gradient-green shadow-lg font-bangla">
                    <i class="fa-solid fa-shield-halved mr-1"></i> {{ __('অনলাইনে ১০০ টাকা পরিশোধ করুন (বিকাশ, নগদ, কার্ড)') }}
                </button>
                <p class="text-center text-[11px] text-slate-500 mt-2 font-bangla">{{ __('পেমেন্ট সফল হলে পাস সাথে সাথে চালু হবে। অথবা নিচে TrxID দিয়ে জমা দিন।') }}</p>
            </form>
        @endif

        <!-- Payment Instructions Box -->
        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 space-y-3 text-xs font-bangla">
            <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-money-bill-transfer text-brand-600"></i>
                <span>{{ __('পেমেন্ট নির্দেশনা (বিকাশ অথবা নগদ)') }}:</span>
            </h3>
            @if(config('services.merchant_number'))
            <ol class="list-decimal list-inside space-y-1.5 text-slate-600 leading-relaxed">
                <li>{{ __('আপনার বিকাশ অথবা নগদ অ্যাপ ওপেন করে') }} <strong>"Payment"</strong> {{ __('অপশন সিলেক্ট করুন।') }}</li>
                <li>{{ __('কৃষিসেবা মার্চেন্ট নম্বর প্রদান করুন') }}: <strong class="text-brand-800 font-mono text-sm">{{ config('services.merchant_number') }}</strong></li>
                <li>{{ __('টাকার পরিমাণ লিখুন') }}: <strong class="text-slate-900 font-bold text-sm">৳{{ __('১০০') }}</strong> ({{ __('একশত টাকা') }})</li>
                <li>{{ __('পেমেন্ট সফল হলে প্রাপ্ত') }} <strong>Transaction ID (TrxID)</strong> {{ __('নিচের ফর্মে লিখে জমা দিন।') }}</li>
            </ol>
            @else
            <x-demo-payment />
            @endif
            <p class="text-[11px] text-brand-700 font-semibold italic bg-white p-2.5 rounded-xl border border-brand-200">
                {{ __('💡 টিপস: পাস সক্রিয় থাকা অবস্থায় নতুন পেমেন্ট করলে বর্তমান মেয়াদের সাথে অতিরিক্ত ৭ দিন স্বয়ংক্রিয়ভাবে যোগ হবে।') }}
            </p>
        </div>

        <!-- Submission Form -->
        <form method="POST" action="{{ route('farmer.consultation.pass.process') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('পেমেন্ট মাধ্যম') }} *</label>
                    <select name="payment_method" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 font-bold">
                        <option value="bkash">{{ __('বিকাশ (bKash)') }}</option>
                        <option value="nagad">{{ __('নগদ (Nagad)') }}</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">{{ __('যে নম্বর থেকে টাকা পাঠিয়েছেন') }} *</label>
                    <input type="text" name="sender_phone" value="{{ old('sender_phone', $farmer->phone) }}" required placeholder="017XXXXXXXX"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1 font-bangla">Transaction ID (TrxID) *</label>
                <div class="flex gap-2">
                    <input type="text" name="trx_id" id="pass_trx_id" value="{{ old('trx_id') }}" required placeholder="{{ __('যেমন: BKASH-98X71Q...') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-mono uppercase focus:ring-2 focus:ring-brand-500 font-bold">
                    <button type="button" onclick="autoFillTrx()" class="px-4 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold whitespace-nowrap">
                        <i class="fa-solid fa-leaf mr-1"></i> {{ __('ডেমো TrxID') }}
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-mustard w-full py-4 rounded-2xl font-bold text-lg font-bangla">
                <i class="fa-solid fa-bolt mr-1"></i> {{ __('১০০ টাকা পেমেন্ট নিশ্চিত করে ৭ দিনের পাস নিন') }}
            </button>
            <p class="text-center text-[11px] text-slate-500 font-bangla">{{ __('প্রশাসক TrxID যাচাই করবেন। ভুল হলে এই ৭ দিন বাতিল হবে।') }}</p>
        </form>

        @if($payments->isNotEmpty())
            <div class="pt-6 border-t border-slate-100 space-y-2 text-xs">
                <h3 class="text-sm font-bold text-slate-900 font-bangla">{{ __('আপনার সাম্প্রতিক পেমেন্ট') }}</h3>
                @foreach($payments as $pay)
                    <div class="flex items-center justify-between py-2 border-b border-slate-100 gap-3">
                        <span class="text-slate-600">{{ $pay->created_at->format('d M, Y') }} • <span class="font-mono">{{ $pay->trx_id }}</span></span>
                        <x-status-badge :status="$pay->status" />
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>

<script>
    function autoFillTrx() {
        const rand = Math.random().toString(36).substring(2, 10).toUpperCase();
        document.getElementById('pass_trx_id').value = 'BKASH-' + rand;
    }
</script>
@endsection
