<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>@yield('title', ($title ?? setting('site_name', 'X-Laundry')) . ' - ' . setting('site_tagline', 'Laundry Service & Dry Cleaning'))</title>
<meta name="author" content="{{ setting('site_name', 'X-Laundry') }}">
<meta name="description" content="@yield('meta_description', setting('meta_description', 'X-Laundry — professional laundry, dry cleaning, pickup & delivery in Nigeria.'))">
<meta name="keywords" content="{{ setting('meta_keywords', 'laundry, dry cleaning, pickup, delivery, Nigeria') }}">
<meta name="robots" content="INDEX,FOLLOW">

{{-- Mobile Specific Metas --}}
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- Favicons --}}
<link rel="apple-touch-icon" sizes="57x57" href="{{ theme_asset('img/favicons/apple-icon-57x57.png') }}">
<link rel="apple-touch-icon" sizes="60x60" href="{{ theme_asset('img/favicons/apple-icon-60x60.png') }}">
<link rel="apple-touch-icon" sizes="72x72" href="{{ theme_asset('img/favicons/apple-icon-72x72.png') }}">
<link rel="apple-touch-icon" sizes="76x76" href="{{ theme_asset('img/favicons/apple-icon-76x76.png') }}">
<link rel="apple-touch-icon" sizes="114x114" href="{{ theme_asset('img/favicons/apple-icon-114x114.png') }}">
<link rel="apple-touch-icon" sizes="120x120" href="{{ theme_asset('img/favicons/apple-icon-120x120.png') }}">
<link rel="apple-touch-icon" sizes="144x144" href="{{ theme_asset('img/favicons/apple-icon-144x144.png') }}">
<link rel="apple-touch-icon" sizes="152x152" href="{{ theme_asset('img/favicons/apple-icon-152x152.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ theme_asset('img/favicons/apple-icon-180x180.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ theme_asset('img/favicons/android-icon-192x192.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ theme_asset('img/favicons/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="96x96" href="{{ theme_asset('img/favicons/favicon-96x96.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ theme_asset('img/favicons/favicon-16x16.png') }}">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="theme-color" content="#ffffff">

{{-- Google Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@300;400;500;600;700;800;900&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700;9..40,800;9..40,900&display=swap" rel="stylesheet">

{{-- All CSS --}}
<link rel="stylesheet" href="{{ theme_asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/fontawesome.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/magnific-popup.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/style.css') }}">
@stack('styles')
