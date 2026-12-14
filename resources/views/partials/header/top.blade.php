{{-- Baris atas: tombol menu (mobile), logo, menu utama. Rata kiri. --}}
<div class="mx-auto flex max-w-[1240px] items-center gap-15 px-8 py-1.5">
    <label for="drawer-toggle" class="flex cursor-pointer items-center text-15xl md:hidden" aria-label="Open menu"><x-ui.icon name="menu" class="size-7" /></label>

    <x-ui.brand class="[&>img]:h-15" />

    <nav class="hidden items-center gap-5 md:flex">
        <x-nav.dropdown label="Home" :href="route('home')" :active="request()->routeIs('home')">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('search', ['sort' => 'newest']) }}">New releases</a>
            <a href="{{ route('search', ['sort' => 'bestseller']) }}">Best sellers</a>
        </x-nav.dropdown>
        <x-nav.link :href="route('collection')" :active="request()->routeIs('collection')">Collection</x-nav.link>
        <x-nav.link :href="route('about')" :active="request()->routeIs('about')">About</x-nav.link>
        <x-nav.link :href="route('profile')" :active="request()->routeIs('profile*')">
        @auth
            <span class="max-w-40 truncate">{{ auth()->user()->username ?? auth()->user()->name }}</span>
        @else
            Profile
        @endauth
        </x-nav.link>
    </nav>

    {{-- Pemberitahuan berjalan menyamping: mengisi ruang kosong di kanan menu (desktop). Hilang sendiri bila kosong. --}}
    @if (! empty($headerNotices))
        <div class="hidden min-w-0 flex-1 justify-end md:flex">
            <x-ui.ticker :items="$headerNotices" class="w-full max-w-2xl" />
        </div>
    @endif

    <div class="ml-auto flex items-center md:hidden">
        @include('partials.header.cart-link')
    </div>
</div>
