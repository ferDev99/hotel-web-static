@extends('app')

@section('title', 'Loading...')

@section('description', env('HOTEL_TAGLINE'))

@section('meta')

    @include('rooms.view.meta')

@endsection

@section('content')

    @include('rooms.view.content.header')

    <section class="sc-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">

                    <input type="hidden" value="{{ $slug }}" id="sc-room-slug">
                    
                    @include('rooms.view.content.details')
                </div>
        
                <div class="col-lg-4">
        
                    @include('rooms.view.content.book')
        
                </div>
            </div>
        </div>
        
    </section>

    @include('rooms.view.modals.added')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/room.css') }}">
@endpush

@push('scripts')
    <script src="{{ mix('js/pages/rooms/view.js') }}" type="text/javascript"></script>
@endpush