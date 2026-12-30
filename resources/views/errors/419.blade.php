@extends('layouts.app')

@section('title', '419 - KrishiSheba')

@section('content')
<x-page-hero scene="sunset-paddy" title="419" :subtitle="__('পেজটি অনেকক্ষণ খোলা ছিল। আবার চেষ্টা করুন।')">
    <a href="{{ route('home') }}" class="btn-mustard inline-block px-7 py-4 rounded-2xl font-bold font-bangla"><i class="fa-solid fa-house mr-1.5"></i> {{ __('Home') }}</a>
</x-page-hero>
@endsection
