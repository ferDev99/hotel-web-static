@extends('app')

@section('title', 'About Us | ' . env('HOTEL_NAME'))

@section('description', env('HOTEL_DESCRIPTION'))

@section('meta')

    @include('about.meta')

@endsection
@section('content')

    @include('about.content.header')

    @include('about.content.about')

    @include('about.content.room')

    @include('about.content.services')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/about-us.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components/carousel.css') }}">
@endpush

@push('scripts')
    {{-- <script src="{{ asset('assets/js/components/card-gallery.js') }}" type="text/javascript"></script> --}}
    {{-- <script src="{{ mix('js/contact-form.js') }}" type="text/javascript"></script> --}}
@endpush