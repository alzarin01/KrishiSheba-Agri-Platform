@extends('layouts.app')

@section('title', __('কৃষি উপকরণ রেজিস্ট্রি') . ' - KrishiSheba Admin')

@section('content')
<x-page-hero scene="compost" focus="50% 45%" :title="__('কৃষি উপকরণ রেজিস্ট্রি ও মজুদ')"
    :subtitle="__('প্রশাসক কর্তৃক প্রত্যায়িত সার, বীজ ও আধুনিক কৃষি যন্ত্রপাতি তালিকাভুক্ত করুন')">
    <a href="{{ route('admin.supplies.create') }}" class="px-5 py-3 rounded-2xl text-white font-bold text-xs gradient-green shadow-md shadow-brand-600/20 flex items-center gap-2 font-bangla">
    <i class="fa-solid fa-plus"></i>
    <span>{{ __('নতুন উপকরণ যোগ করুন') }}</span>
</a>
</x-page-hero>
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-4 px-6 font-bangla">{{ __('উপকরণের নাম') }}</th>
                        <th class="py-4 px-6 font-bangla">{{ __('বিভাগ') }}</th>
                        <th class="py-4 px-6 font-bangla text-right">{{ __('মূল্য') }}</th>
                        <th class="py-4 px-6 font-bangla text-right">{{ __('মজুদ') }}</th>
                        <th class="py-4 px-6 font-bangla text-center">{{ __('অবস্থা') }}</th>
                        <th class="py-4 px-6 font-bangla text-right">{{ __('অ্যাকশন') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($supplies as $supply)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-bold text-slate-900 font-bangla">
                                <div class="flex items-center gap-4 min-w-[16rem]"><img src="{{ $supply->photo_url }}" alt="" loading="lazy" class="w-14 h-14 rounded-2xl object-cover shrink-0"><span class="text-base leading-snug">{{ app()->getLocale() === 'bn' ? $supply->name_bn : $supply->name_en }}@unless($supply->image_url)<span class="text-xs text-slate-600 block font-normal">{{ __('প্রতীকী ছবি') }}</span>@endunless</span></div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 uppercase font-bold text-[10px]">
                                    {{ __($supply->category) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right font-black text-brand-700 text-sm">
                                ৳{{ number_format($supply->price, 2) }} <span class="text-[10px] text-slate-400 font-normal">/{{ __($supply->unit) }}</span>
                            </td>
                            <td class="py-4 px-6 text-right font-bold text-slate-800">
                                {{ $supply->stock + 0 }} {{ __($supply->unit) }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $supply->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $supply->is_active ? __('সক্রিয়') : __('নিষ্ক্রিয়') }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.supplies.edit', $supply->id) }}" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.supplies.delete', $supply->id) }}" onsubmit="return confirm(@js(__('মুছে ফেলতে চান?')))">
                                        @csrf
                                        <button type="submit" class="p-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 font-bangla">
                                {{ __('কোনো উপকরণ যুক্ত নেই।') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $supplies->links() }}
    </div>
</div>
@endsection
