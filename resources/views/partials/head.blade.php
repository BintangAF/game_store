<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', config('app.name')) | VIRRATE</title>
<meta name="description" content="@yield('meta_description', 'VIRRATE is an online game store: browse games by category, read reviews, save a wishlist and buy your next favorite.')">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icon-192.png') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
@php
    $preloadFonts = [
        'node_modules/@fontsource/pixelify-sans/files/pixelify-sans-latin-500-normal.woff2',
        'node_modules/@fontsource/pixelify-sans/files/pixelify-sans-latin-700-normal.woff2',
        'node_modules/@fontsource/sansation/files/sansation-latin-400-normal.woff2',
    ];
@endphp
<link rel="preload" as="image" href="{{ asset('images/brand/logo-header.png') }}" fetchpriority="high">
@foreach ($preloadFonts as $font)
    @php
        try { $fontUrl = Vite::asset($font); } catch (\Throwable $e) { $fontUrl = null; }
    @endphp
    @if ($fontUrl)
        <link rel="preload" as="font" type="font/woff2" href="{{ $fontUrl }}" crossorigin>
    @endif
@endforeach
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('head')
