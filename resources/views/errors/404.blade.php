@extends('app')

@section('title', 'Page not found | ' . env('HOTEL_NAME'))

@section('description', 'Page you are looking for is not found.')

@section('content')

<section class="sc-section">
    
    <div class="container p-4">
        <div class="row">
            <div class="col-lg-6 col-md-12 col-12">
                <div>
                    <h3>404</h3>
                    <h2 class="sc-text-primary-color">Page not found.</h2>
                    <p class="mt-1">
                        Maybe, you may have mistyped the address or the page may have been moved.
                    </p>

                    <div class="mt-2">
                        <a href="/">
                            <p class="sc-text-primary-color">Back to Home</p>
                        </a>
                    </div>
                    
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-12">
                <div class="text-center">
                    <img src="{{ asset('assets/images/errors/page-not-found.png')}}" alt="Page not found">
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
