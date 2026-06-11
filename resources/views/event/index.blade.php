@extends('app')

@section('title', 'Events | ' . env('HOTEL_NAME'))

@section('description', env('HOTEL_DESCRIPTION'))

@section('meta')

    @include('event.meta')

@endsection
@section('content')

    @include('event.content.header')

    @include('event.content.about')

    @include('event.content.wedding')

    @include('event.content.function')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/event.css') }}">
@endpush

@push('scripts')
    {{-- <script src="{{ mix('js/contact-form.js') }}" type="text/javascript"></script> --}}
@endpush