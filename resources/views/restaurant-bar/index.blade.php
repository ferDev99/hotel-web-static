@extends('app')

@section('title', 'Restaurant & Bar | ' . env('HOTEL_NAME'))

@section('description', env('HOTEL_DESCRIPTION'))

@section('meta')

    @include('restaurant-bar.meta')

@endsection
@section('content')

    @include('restaurant-bar.content.header')

    @include('restaurant-bar.content.about')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/restaurant-bar.css') }}">
@endpush

@push('scripts')
    {{-- <script src="{{ mix('js/contact-form.js') }}" type="text/javascript"></script> --}}
@endpush