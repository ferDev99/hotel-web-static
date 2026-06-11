@extends('app')

@section('title', 'Restaurant | ' . env('HOTEL_NAME'))

@section('description', env('HOTEL_DESCRIPTION'))

@section('meta')

    @include('restaurant.meta')

@endsection
@section('content')

    @include('restaurant.content.header')

    @include('restaurant.content.about')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/restaurant.css') }}">
@endpush

@push('scripts')
    {{-- <script src="{{ mix('js/contact-form.js') }}" type="text/javascript"></script> --}}
@endpush