@extends('app')

@section('title', 'Checkout | ' . env('HOTEL_NAME'))

@section('description', env('HOTEL_DESCRIPTION'))

@section('content')

    @include('checkout.content.header')

    <div class="sc-section">
        <div class="container">
            
            <div class="row g-5">
    
                <div class="col-lg-8">
                    
                    @include('checkout.content.rooms')
    
                </div>
    
                <div class="col-lg-4">
                    
                    @include('checkout.content.guest')
                    
                </div>
            </div>
        </div>
    </div>

    @include('checkout.modals.complete')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/checkout.css') }}">
@endpush

@push('scripts')
    <script src="{{ mix('js/pages/checkout/view.js') }}" type="text/javascript"></script>
@endpush