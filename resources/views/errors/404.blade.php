@extends('layouts.app')

@section('title', '404 - KrishiSheba')

@section('content')
<x-page-hero scene="village-path" title="404" :subtitle="__('এই পথে কোনো পেজ নেই।')">
    <a href="{{ route('home') }}" class="btn-mustard inline-block px-7 py-4 rounded-2xl font-bold font-bangla"><i class="fa-solid fa-house mr-1.5"></i> {{ __('Home') }}</a>
</x-page-hero>
@endsection
