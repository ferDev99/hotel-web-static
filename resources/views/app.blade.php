<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title')</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width height=device-height initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description')">
    <meta name="author" content="HOTEL NAME">
    <meta name="robots" content="index, follow">
    @yield('meta')

    {{-- <link rel="icon" href="{{ asset('favicon-scope88-blue.ico') }}" type="image/x-icon"> --}}

    <link rel="stylesheet" href="{{ asset('assets/css/plugins/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/all.min.css') }}">

    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-Avb2QiuDEEvB4bZJYdft2mNjVShBftLdPG8FJ0V7irTLQ8Uo0qcPxh4Plq7G5tGm0rU+1SPhVotteLpBERwTkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    @stack('styles')
</head>
<body>
    <div class="sc-splashscreen-wrapper">
        <div
            class="container p-4"
            data-aos="fade-up"
            data-aos-duration="1000"
            data-aos-once="true">
            <div class="text-center sc-text-light-color">
                <span class="sc-splashscreen"><span class="sc-splashscreen-inner"></span></span>
            </div>
        </div>
    </div>

    @include('layouts.navbar')
  
    @yield('content')

    @include('layouts.footer')

    <script src="{{ asset('assets/js/plugins/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/aos.js') }}"></script>
    {{-- <script src="https://unpkg.com/aos@next/dist/aos.js"></script> --}}

    @stack('scripts')

    <script>
        AOS.init();

        $(window).scroll(function () {
            $("nav").toggleClass("scrolled", $(this).scrollTop() > 50);
        });

        setTimeout(function () {
            $(".sc-splashscreen-wrapper").fadeToggle();
        }, 1000);

        if (!$('.header-section').length)
        {
            $('nav').addClass('bg-no-banner');
        }
    </script>
</body>
</html>