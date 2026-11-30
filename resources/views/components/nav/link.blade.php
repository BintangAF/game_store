{{-- Tautan menu berbentuk pil. <x-nav.link :href="route('collection')" :active="request()->routeIs('collection')">Koleksi</x-nav.link> --}}
@props(['href', 'active' => false, 'outline' => false])
<a href="{{ $href }}" @class([
    'inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 font-display text-base font-medium transition-colors',
    'bg-accent-2 font-bold text-white' => $active,
    'bg-fg/25 text-fg hover:bg-accent-2/45' => ! $active && $outline,
    'text-muted hover:bg-fg/8 hover:text-fg' => ! $active && ! $outline,
])>{{ $slot }}</a>
