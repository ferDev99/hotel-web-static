@extends('app')

@section('title', 'Welcome to ' . env('HOTEL_NAME'))

@section('description', env('HOTEL_DESCRIPTION'))

@section('meta')

    @include('home.meta')

@endsection
@section('content')

    @include('home.content.header')

    @include('home.content.about')

    @include('home.content.rooms')

    @include('home.content.amenities')

    @include('home.content.location')

    @include('home.content.testimonials')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/home.css') }}">
@endpush


@push('scripts')
    <script src="{{ mix('js/pages/home/view.js') }}" type="text/javascript"></script>
@endpush