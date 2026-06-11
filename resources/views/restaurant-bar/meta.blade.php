<link ref="canonical" href="{{ env('APP_URL') }}">
<meta name="keywords" content="hotel website"/>

<!-- Facebok meta tags -->
<meta property="fb:app_id" content="{{ env('FB_APP_ID') }}"/>
<meta property="og:locale" content="{{ env('FB_LOCALE') }}">
<meta property="og:site_name" content="{{ env('FB_USERNAME') }}"/>
<meta property="og:title" content="Restaurant & Bar | {{ env('HOTEL_NAME') }}" />
<meta property="og:description" content="{{ env('HOTEL_DESCRIPTION')}}"/>
<meta property="og:type" content="website"/>
<meta property="og:url" content="{{ env('APP_URL') }}"/>
<meta property="og:image" content="{{ asset('assets/images/logo-banner.jpg') }}"/>
<meta property="og:image:alt" content="{{ env('HOTEL_TAGLINE')}}"/>
<meta property="og:image:width" content="1920"/>
<meta property="og:image:height" content="780" />
<!-- End of Facebook meta tags-->

<!-- Twitter meta tags -->
<meta property="twitter:site" content="{{ env('TW_USERNAME') }}" />
<meta property="twitter:card" content="{{ env('TW_CARD') }}"/>
<meta property="twitter:title" content="Restaurant & Bar | {{ env('HOTEL_NAME') }}">
<meta property="twitter:description" content="{{ env('HOTEL_DESCRIPTION')}}">
<meta property="twitter:url" content="{{ env('APP_URL') }}">
<meta property="twitter:image" content="{{ asset('assets/images/logo-banner.jpg') }}">
<meta property="twitter:image:alt" content="{{ env('HOTEL_TAGLINE')}}"/>
<!-- End of Twitter meta tags -->