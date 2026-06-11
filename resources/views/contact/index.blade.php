@extends('app')

@section('title', 'Contact Us | ' . env('HOTEL_NAME'))

@section('description', env('HOTEL_DESCRIPTION'))

@section('meta')

    @include('contact.meta')

@endsection
@section('content')

    @include('contact.content.header')

    @include('contact.content.contact')

    @include('contact.content.conversation')

    @include('contact.content.location')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/contact-us.css') }}">
@endpush

@push('scripts')
    {{-- <script src="{{ mix('js/contact-form.js') }}" type="text/javascript"></script> --}}
@endpush