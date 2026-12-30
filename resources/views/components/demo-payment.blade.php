{{-- Shown while MERCHANT_NUMBER is empty, so nobody sends real money to a stranger --}}
<div role="note" {{ $attributes->merge(['class' => 'flex gap-3 items-start p-4 rounded-2xl border-2 border-amber-400 bg-amber-50 text-amber-900 font-bangla']) }}>
    <i class="fa-solid fa-triangle-exclamation text-xl mt-0.5"></i>
    <p class="text-sm leading-relaxed"><strong class="block text-base">{{ __('এটি ডেমো সাইট, আসল টাকা পাঠাবেন না।') }}</strong>{{ __('পরীক্ষা করতে নিচের ‘ডেমো TrxID’ বোতাম চাপুন।') }}</p>
</div>
