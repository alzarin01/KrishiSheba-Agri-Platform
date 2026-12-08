@extends('layouts.app')

@section('title', 'কৃষি পরামর্শ ফোরাম - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 font-bangla">কৃষি পরামর্শ ও প্রশ্নোত্তর</h1>
            <p class="text-xs text-slate-500 font-bangla">বিশেষজ্ঞদের কাছ থেকে আপনার ফসলের রোগের সঠিক সমাধান ও প্রেসক্রিপশন দেখুন</p>
        </div>

        <div class="flex items-center gap-3">
            @if($farmer->hasActiveConsultation())
                <a href="{{ route('farmer.chat') }}" class="px-4 py-2.5 rounded-xl bg-white border border-brand-300 text-brand-800 hover:bg-brand-50 font-bold text-xs shadow-sm flex items-center gap-1.5 font-bangla">
                    <i class="fa-solid fa-comments text-brand-600"></i> লাইভ চ্যাট
                </a>
                <a href="{{ route('farmer.advice.ask') }}" class="px-5 py-2.5 rounded-xl gradient-green text-white font-bold text-xs shadow-sm flex items-center gap-1.5 font-bangla">
                    <i class="fa-solid fa-circle-question"></i> নতুন প্রশ্ন করুন
                </a>
            @else
                <a href="{{ route('farmer.consultation.pass') }}" class="px-5 py-2.5 rounded-xl bg-amber-500 text-brand-950 font-bold text-xs shadow-sm flex items-center gap-1.5 font-bangla">
                    <i class="fa-solid fa-bolt"></i> ৭ দিনের পাস নিন (১০০ টাকা)
                </a>
            @endif
        </div>
    </div>

    <!-- Active Pass Status Alert -->
    @if(!$farmer->hasActiveConsultation())
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 flex items-center justify-between text-xs font-bangla">
            <span><i class="fa-solid fa-triangle-exclamation mr-1.5"></i> বিশেষজ্ঞদের প্রশ্ন করতে ও লাইভ চ্যাট করতে আপনার একটি সক্রিয় ৭ দিনের পাস প্রয়োজন।</span>
            <a href="{{ route('farmer.consultation.pass') }}" class="font-bold underline text-amber-800">পাস আনলক করুন &rarr;</a>
        </div>
    @endif

    <!-- Inquiries List -->
    <div class="space-y-4">
        @forelse($requests as $req)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 border-b border-slate-100 gap-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-2.5 py-1 rounded-full font-bangla">
                            ফসল: {{ $req->crop_name }}
                        </span>
                        <span class="text-xs text-slate-400">• {{ $req->created_at->format('d M, Y h:i A') }}</span>
                    </div>

                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $req->status === 'answered' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $req->status === 'answered' ? 'উত্তর দেওয়া হয়েছে' : 'উত্তর অপেক্ষমাণ' }}
                    </span>
                </div>

                <!-- Query Details -->
                <div class="space-y-2">
                    <h3 class="text-base font-bold text-slate-900 font-bangla">{{ $req->title }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed font-bangla">{{ $req->description }}</p>

                    @if($req->photo)
                        <div class="pt-2">
                            <span class="text-[10px] text-slate-400 block mb-1">সংযুক্ত ছবি:</span>
                            <img src="{{ asset('storage/' . $req->photo) }}" alt="Crop Disease" class="w-32 h-24 object-cover rounded-xl border border-slate-200">
                        </div>
                    @endif
                </div>

                <!-- Expert Reply Box -->
                @if($req->status === 'answered' && $req->expert_reply)
                    <div class="mt-4 p-5 rounded-2xl bg-gradient-to-r from-emerald-50 to-brand-50 border border-emerald-200 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-emerald-900 flex items-center gap-1.5 font-bangla">
                                <i class="fa-solid fa-user-doctor text-emerald-600"></i>
                                <span>কৃষি বিশেষজ্ঞের প্রেসক্রিপশন ({{ $req->expert ? $req->expert->name : 'Senior Agronomist' }}):</span>
                            </span>
                            <span class="text-[10px] text-emerald-700 font-mono">{{ $req->replied_at ? $req->replied_at->format('d M, h:i A') : '' }}</span>
                        </div>
                        <p class="text-xs text-slate-800 leading-relaxed font-bangla whitespace-pre-line pl-5 border-l-2 border-emerald-400">
                            {{ $req->expert_reply }}
                        </p>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-16 bg-white rounded-3xl border border-slate-200">
                <i class="fa-solid fa-clipboard-question text-5xl text-slate-300 mb-3"></i>
                <p class="text-slate-500 font-bangla">আপনি এখনো কোনো প্রশ্ন জমা দেননি।</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $requests->links() }}
    </div>
</div>
@endsection
