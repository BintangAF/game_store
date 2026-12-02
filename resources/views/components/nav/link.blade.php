{{-- Tautan menu gaya Steam: teks polos, garis bawah untuk halaman aktif, sedikit "penyet" saat kursor di atasnya.
     <x-nav.link :href="route('collection')" :active="request()->routeIs('collection')">Koleksi</x-nav.link>
     Varian outline (Wishlist) tetap berbentuk pil. --}}
@props(['href', 'active' => false, 'outline' => false])
<a href="{{ $href }}" @class([
    'inline-flex items-center gap-1.5 px-3.5 py-2 font-display text-base font-medium transition duration-150 ease-out motion-reduce:transition-none',
    'rounded-full' => $outline,
    'relative rounded-md hover:scale-95 active:scale-90 after:absolute after:inset-x-3.5 after:bottom-0 after:h-0.5 after:origin-center after:rounded-full after:bg-accent after:transition-transform after:duration-200 motion-reduce:after:transition-none' => ! $outline,
    'bg-accent-2 text-white' => $outline && $active,
    'bg-fg/25 text-fg hover:bg-accent-2/45' => $outline && ! $active,
    'text-fg after:scale-x-100' => ! $outline && $active,
    'text-muted after:scale-x-0 hover:text-fg hover:after:scale-x-100' => ! $outline && ! $active,
])>{{ $slot }}</a>
