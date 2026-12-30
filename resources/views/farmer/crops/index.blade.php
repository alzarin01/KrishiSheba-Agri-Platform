@extends('layouts.app')

@section('title', __('আমার ফসল ইনভেন্টরি') . ' - KrishiSheba')

@section('content')
<x-page-hero scene="harvest" focus="50% 36%" :title="__('আমার ফসল ইনভেন্টরি')"
    :subtitle="__('আপনার খামারের ফসল তালিকাভুক্ত করুন ও পরিচালনা করুন')">
    <a href="{{ route('farmer.crops.create') }}" class="px-5 py-3 rounded-2xl text-white font-bold text-xs gradient-green shadow-md shadow-brand-600/20 flex items-center gap-2 font-bangla">
    <i class="fa-solid fa-plus"></i>
    <span>{{ __('নতুন ফসল যোগ করুন') }}</span>
</a>
</x-page-hero>
<div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 font-bangla">
        @forelse($crops as $crop)
            @php $name = app()->getLocale() === 'bn' ? $crop->name_bn : $crop->name_en; @endphp
            <div class="reveal flex" style="--d:{{ $loop->index % 3 }}">
                <article class="crop-card glass w-full">
                    <div class="crop-photo">
                        <img src="{{ $crop->photo_url }}" alt="" loading="lazy">
                        <span class="absolute z-10 bottom-3 left-4 text-white text-sm font-bold">
                            @if($crop->status === 'approved') <i class="fa-solid fa-circle-check text-[#b6f07a] mr-1"></i>{{ __('অনুমোদিত') }}
                            @elseif($crop->status === 'pending') <i class="fa-solid fa-hourglass-half text-[#ffd75a] mr-1"></i>{{ __('অনুমোদনের অপেক্ষায়') }}
                            @else <i class="fa-solid fa-circle-xmark text-[#ffb199] mr-1"></i>{{ __('প্রত্যাখ্যাত') }} @endif
                        </span>
                    </div>
                    <div class="price-tag"><strong class="block text-lg font-black">৳{{ number_format($crop->price, 0) }}</strong><span class="text-[11px] font-semibold">/ {{ __($crop->unit) }}</span></div>
                    <div class="p-5 flex-1 flex flex-col">
                        <p class="text-xs font-semibold text-brand-700 pr-20">{{ $crop->category ? (app()->getLocale() === 'bn' ? $crop->category->name_bn : $crop->category->name_en) : __('সাধারণ') }}</p>
                        <h2 class="mt-1 text-xl font-bold leading-snug text-slate-900">{{ $name }}</h2>
                        <p class="mt-1 text-slate-700">{{ __('মজুদ') }}: <strong>{{ $crop->stock + 0 }} {{ __($crop->unit) }}</strong></p>
                        @if($crop->status === 'rejected' && $crop->admin_notes)
                            <p class="mt-3 rounded-xl bg-red-50 text-red-800 text-sm p-3">{{ $crop->admin_notes }}</p>
                        @endif
                        @unless($crop->image_url)
                            <p class="mt-2 text-sm text-slate-600"><i class="fa-solid fa-camera mr-1"></i>{{ __('প্রতীকী ছবি দেখানো হচ্ছে। নিজের ফসলের ছবি দিলে ক্রেতার আস্থা বাড়ে।') }}</p>
                        @endunless
                        <div class="mt-auto pt-5 flex gap-3">
                            <a href="{{ route('farmer.crops.edit', $crop->id) }}" class="gradient-green flex-1 text-center text-white py-3 rounded-xl font-bold"><i class="fa-solid fa-pen-to-square mr-1"></i> {{ __('সম্পাদনা') }}</a>
                            <form method="POST" action="{{ route('farmer.crops.delete', $crop->id) }}" onsubmit="return confirm(@js(__('আপনি কি নিশ্চিত যে এই ফসলটি তালিকা থেকে মুছে ফেলতে চান?')))">
                                @csrf
                                <button type="submit" aria-label="{{ __('মুছুন') }}" class="w-12 h-full rounded-xl bg-red-50 hover:bg-red-100 text-red-700 transition"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <x-empty icon="fa-seedling" :text="__('আপনি এখনো কোনো ফসল যোগ করেননি। উপরের \'নতুন ফসল যোগ করুন\' বাটনে ক্লিক করুন।')" class="col-span-full glass rounded-3xl" />
        @endforelse
    </div>

    <div>
        {{ $crops->links() }}
    </div>
</div>
@endsection
