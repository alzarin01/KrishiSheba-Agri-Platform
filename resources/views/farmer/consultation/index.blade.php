@extends('layouts.app')

@section('title', __('কৃষি পরামর্শ ফোরাম') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="blight" focus="50% 50%" :title="__('কৃষি পরামর্শ ও প্রশ্নোত্তর')"
    :subtitle="__('বিশেষজ্ঞদের কাছ থেকে আপনার ফসলের রোগের সঠিক সমাধান ও প্রেসক্রিপশন দেখুন')">
    <div class="flex items-center gap-3">
    @if($farmer->hasActiveConsultation())
        <a href="{{ route('farmer.chat') }}" class="px-4 py-2.5 rounded-xl bg-white border border-brand-300 text-brand-800 hover:bg-brand-50 font-bold text-xs shadow-sm flex items-center gap-1.5 font-bangla">
            <i class="fa-solid fa-comments text-brand-600"></i> {{ __('লাইভ চ্যাট') }}
        </a>
        <a href="{{ route('farmer.advice.ask') }}" class="px-5 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm flex items-center gap-1.5 font-bangla">
            <i class="fa-solid fa-circle-question"></i> {{ __('নতুন প্রশ্ন করুন') }}
        </a>
    @else
        <a href="{{ route('farmer.consultation.pass') }}" class="px-5 py-2.5 rounded-xl bg-amber-500 text-brand-950 font-bold text-xs shadow-sm flex items-center gap-1.5 font-bangla">
            <i class="fa-solid fa-bolt"></i> {{ __('৭ দিনের পাস নিন (১০০ টাকা)') }}
        </a>
    @endif
</div>
</x-page-hero>
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <!-- Active Pass Status Alert -->
    @if(!$farmer->hasActiveConsultation())
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex items-center justify-between text-xs font-bangla">
            <span><i class="fa-solid fa-triangle-exclamation mr-1.5"></i> {{ __('বিশেষজ্ঞদের প্রশ্ন করতে ও লাইভ চ্যাট করতে আপনার একটি সক্রিয় ৭ দিনের পাস প্রয়োজন।') }}</span>
            <a href="{{ route('farmer.consultation.pass') }}" class="font-bold underline text-amber-800">{{ __('পাস আনলক করুন') }} <i class="fa-solid fa-arrow-right text-xs ml-0.5"></i></a>
        </div>
    @endif

    <!-- Inquiries List -->
    <div class="space-y-4">
        @forelse($requests as $req)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 border-b border-slate-100 gap-2">
                    <div class="flex items-center gap-4 font-bangla">
                        <img src="{{ \App\Support\StockPhoto::crop($req->crop_name) }}" alt="" class="w-16 h-16 rounded-2xl object-cover shrink-0">
                        <div><strong class="text-lg text-slate-900 block leading-tight">{{ $req->crop_name }}</strong><span class="text-xs text-slate-600">{{ $req->created_at->format('d M, Y h:i A') }}</span></div>
                    </div>

                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $req->status === 'answered' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $req->status === 'answered' ? __('উত্তর দেওয়া হয়েছে') : __('উত্তর অপেক্ষমাণ') }}
                    </span>
                </div>

                <!-- Query Details -->
                <div class="space-y-2">
                    <h3 class="text-xl font-bold text-slate-900 font-bangla">{{ $req->title }}</h3>
                    <p class="text-base text-slate-700 leading-relaxed font-bangla">{{ $req->description }}</p>

                    @if($req->photo)
                        <div class="pt-2">
                            <span class="text-[10px] text-slate-400 block mb-1">{{ __('সংযুক্ত ছবি') }}:</span>
                            <img src="{{ asset('storage/' . $req->photo) }}" alt="Crop Disease" class="w-48 h-36 object-cover rounded-xl border border-slate-200">
                        </div>
                    @endif
                </div>

                <!-- Expert Reply Box -->
                @if($req->status === 'answered' && $req->expert_reply)
                    <div class="mt-4 p-5 rounded-2xl bg-gradient-to-r from-emerald-50 to-brand-50 border border-emerald-200 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-emerald-900 flex items-center gap-1.5 font-bangla">
                                <i class="fa-solid fa-user-doctor text-emerald-600"></i>
                                <span>{{ __('কৃষি বিশেষজ্ঞের প্রেসক্রিপশন') }} ({{ $req->expert ? $req->expert->name : 'Senior Agronomist' }}):</span>
                            </span>
                            <span class="text-[10px] text-emerald-700 font-mono">{{ $req->replied_at ? $req->replied_at->format('d M, h:i A') : '' }}</span>
                        </div>
                        <p class="text-base text-slate-800 leading-relaxed font-bangla whitespace-pre-line">{{ $req->expert_reply }}</p>
                        @if($req->expert)
                            @php $mine = $myRatings->get($req->expert_id); @endphp
                            <form method="POST" action="{{ route('farmer.advice.rate', $req->id) }}" class="flex flex-wrap items-center gap-2 pt-3 text-xs font-bangla">
                                @csrf
                                <label for="rating-{{ $req->id }}" class="font-bold text-slate-700">{{ __('এই বিশেষজ্ঞকে রেটিং দিন') }}:</label>
                                <select id="rating-{{ $req->id }}" name="rating" class="px-3 py-1.5 rounded-xl border border-slate-200 font-bold text-amber-700">
                                    @for($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" @selected(($mine->rating ?? 5) === $i)>{{ str_repeat('★', $i) }} ({{ $i }})</option>
                                    @endfor
                                </select>
                                <input type="text" name="comment" value="{{ $mine->comment ?? '' }}" maxlength="1000" placeholder="{{ __('মতামত (ঐচ্ছিক)') }}" class="flex-1 min-w-[160px] px-3 py-1.5 rounded-xl border border-slate-200">
                                <button type="submit" class="px-4 py-1.5 rounded-xl gradient-green text-white font-bold">{{ $mine ? __('রেটিং বদলান') : __('রেটিং দিন') }}</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <x-empty icon="fa-clipboard-question" :text="__('আপনি এখনো কোনো প্রশ্ন জমা দেননি।')" class="glass rounded-3xl" />
        @endforelse
    </div>

    <div>
        {{ $requests->links() }}
    </div>
</div>
@endsection
