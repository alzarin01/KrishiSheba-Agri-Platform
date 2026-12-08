@extends('layouts.app')

@section('title', 'আমার ফসল ইনভেন্টরি - KrishiSheba')

@section('content')
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-200 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 font-bangla">আমার ফসল ইনভেন্টরি</h1>
            <p class="text-xs text-slate-500 font-bangla">আপনার খামারের ফসল তালিকাভুক্ত করুন ও পরিচালনা করুন</p>
        </div>
        <a href="{{ route('farmer.crops.create') }}" class="px-5 py-3 rounded-2xl text-white font-bold text-xs gradient-green shadow-md shadow-brand-600/20 flex items-center gap-2 font-bangla">
            <i class="fa-solid fa-plus"></i>
            <span>নতুন ফসল যোগ করুন</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">ছবি ও ফসলের নাম</th>
                        <th class="py-4 px-6 font-bangla">বিভাগ</th>
                        <th class="py-4 px-6 font-bangla text-right">দর (প্রতি ইউনিট)</th>
                        <th class="py-4 px-6 font-bangla text-right">মজুদ</th>
                        <th class="py-4 px-6 font-bangla text-center">অবস্থা (Status)</th>
                        <th class="py-4 px-6 font-bangla text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($crops as $crop)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                        @if($crop->image_url)
                                            <img src="{{ $crop->image_url }}" alt="{{ $crop->name_en }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full gradient-green flex items-center justify-center text-white">
                                                <i class="fa-solid fa-wheat-awn"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <strong class="text-slate-900 block font-bangla text-sm">{{ $crop->name_bn }}</strong>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $crop->name_en }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-bangla">
                                <span class="bg-brand-50 text-brand-700 px-2 py-0.5 rounded font-bold text-[10px]">
                                    {{ $crop->category ? (app()->getLocale() === 'bn' ? $crop->category->name_bn : $crop->category->name_en) : 'সাধারণ' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right font-black text-brand-700 text-sm">
                                ৳{{ number_format($crop->price, 0) }} <span class="text-[10px] text-slate-400 font-normal">/{{ $crop->unit }}</span>
                            </td>
                            <td class="py-4 px-6 text-right font-bold text-slate-800">
                                {{ $crop->stock }} {{ $crop->unit }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($crop->status === 'approved')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                                        <i class="fa-solid fa-check"></i> অনুমোদিত
                                    </span>
                                @elseif($crop->status === 'pending')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200">
                                        <i class="fa-solid fa-clock"></i> অনুমোদনের অপেক্ষায়
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-700 bg-red-50 px-2.5 py-1 rounded-full border border-red-200" title="{{ $crop->admin_notes }}">
                                        <i class="fa-solid fa-xmark"></i> প্রত্যাখ্যাত
                                    </span>
                                    @if($crop->admin_notes)
                                        <p class="text-[10px] text-red-500 mt-1 italic">{{ $crop->admin_notes }}</p>
                                    @endif
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('farmer.crops.edit', $crop->id) }}" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form method="POST" action="{{ route('farmer.crops.delete', $crop->id) }}" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই ফসলটি তালিকা থেকে মুছে ফেলতে চান?')">
                                        @csrf
                                        <button type="submit" class="p-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold transition">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 font-bangla">
                                আপনি এখনো কোনো ফসল যোগ করেননি। উপরের 'নতুন ফসল যোগ করুন' বাটনে ক্লিক করুন।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $crops->links() }}
    </div>
</div>
@endsection
