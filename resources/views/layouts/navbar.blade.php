<!-- navigation menu -->
<nav class="navbar navbar-expand-lg fixed-top z-2 bgcolor">
    <div class="container">
        <a class="sc-nav-link" href="/">
            <h3><strong>{{ env('HOTEL_NAME')}}</strong></h3>
        </a>
        <button
            class="navbar-toggler collapsed shadow-none border-0"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="toggler-icon top-bar"></span>
            <span class="toggler-icon middle-bar"></span>
            <span class="toggler-icon bottom-bar"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="sc-nav-link" href="{{ url('/rooms') }}">
                        <small>ROOMS</small>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="sc-nav-link" href="{{ url('/restaurant') }}">
                        <small>RESTAURANT</small>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="sc-nav-link" href="{{ url('/events') }}">
                        <small>EVENTS</small>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="sc-nav-link" href="{{ url('/about') }}">
                        <small>ABOUT US</small>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="sc-nav-link" href="{{ url('/contact') }}">
                        <small>CONTACT US</small>
                    </a>
                </li>

                <li class="nav-item">
                    <div style="padding: 5px 5px;" class="sc-hidden" id="sc-navbar-book">
                        <a href="{{ url('/checkout') }}" class="btn btn-light btn-small position-relative"
                            style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                            <span><i class="fas fa-book-open sc-text-primary-color"></i></span>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="sc-navbar-book-count">
                            
                            </span>
                        </a>
                    </div>
                    
                    <a class="sc-nav-link" href="{{ url('/checkout') }}" id="sc-navbar-book-empty">
                        <small><i class="fas fa-book-open"></i></small>
                    </a>
                </li>
                {{-- <div class="booking-btn">
                    <a class="sc-btn sc-btn-secondary ms-3" href="{{ url('/book-now') }}">
                        <b>BOOK NOW</b></a
                    >
                </div> --}}
            </ul>
        </div>
    </div>
</nav>
<!-- navigation menu ends -->

@push('scripts')
    <script src="{{ mix('js/layout/navbar.js') }}" type="text/javascript"></script>
@endpush