@extends('layouts.app')

@section('title', '403 - KrishiSheba')

@section('content')
<x-page-hero scene="paddy-path" title="403" :subtitle="__('এই পেজ দেখার অনুমতি আপনার নেই।')">
    <a href="{{ route('home') }}" class="btn-mustard inline-block px-7 py-4 rounded-2xl font-bold font-bangla"><i class="fa-solid fa-house mr-1.5"></i> {{ __('Home') }}</a>
</x-page-hero>
@endsection
