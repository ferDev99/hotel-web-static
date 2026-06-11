@extends('app')

@section('title', 'Rooms | ' . env('HOTEL_NAME'))

@section('description', env('HOTEL_DESCRIPTION'))

@section('meta')

    @include('rooms.list.meta')

@endsection
@section('content')

    @include('rooms.list.content.header')

    @include('rooms.list.content.about')

    @include('rooms.list.content.rooms')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/rooms.css') }}">
@endpush

@push('scripts')
    <script src="{{ mix('js/pages/rooms/list.js') }}" type="text/javascript"></script>
@endpush