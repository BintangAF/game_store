{{-- Kerangka utama toko: head, header (2 baris), menu samping mobile, konten, footer. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body data-js="game-tip hero-video" class="flex min-h-screen flex-col bg-base font-sansation text-fg antialiased">
    {{-- Checkbox ini membuka menu samping di mobile. Harus berada sebelum partial drawer. --}}
    <input id="drawer-toggle" type="checkbox" class="peer sr-only">
    @include('partials.header.mobile-drawer')

    <header class="relative z-30 md:sticky md:top-0" data-js="header-scroll">
        {{-- Mobile: header ala Steam. Tidak menempel saat digulir. Desktop memakai dua baris di bawahnya. --}}
        @include('partials.header.mobile-bar')

        {{-- Header atas: logo dan pengumuman --}}
        <div class="relative z-20 border-b border-line max-md:hidden bg-header-top/50 shadow-elev backdrop-blur-sm">
            <div data-header-top>
                @include('partials.header.top')
            </div>
        </div>

        {{-- Navigasi toko --}}
        <div class="relative z-10 border-b border-line max-md:hidden bg-header-nav/40 shadow-elev backdrop-blur-sm">
            <div data-header-store>
                @include('partials.header.store-nav')
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-[1240px] flex-1 px-4 pb-12 pt-5 md:px-5 md:pb-16 md:pt-7">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.footer')
    @stack('scripts')
</body>
</html>