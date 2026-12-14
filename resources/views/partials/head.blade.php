<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', config('app.name')) | VIRRATE</title>
@php
    // Muat font lebih awal agar teks tidak sempat tampil dengan font cadangan lalu berpindah.
    $preloadFonts = [
        'node_modules/@fontsource/pixelify-sans/files/pixelify-sans-latin-500-normal.woff2',
        'node_modules/@fontsource/pixelify-sans/files/pixelify-sans-latin-700-normal.woff2',
        'node_modules/@fontsource/sansation/files/sansation-latin-400-normal.woff2',
    ];
@endphp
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
