{{--
  Jejak halaman (breadcrumb). Item dengan kunci teks = link, item tanpa kunci = teks biasa.
  Item terakhir selalu jadi halaman aktif (bukan link).
  <x-ui.breadcrumb :items="['Beranda' => route('home'), 'Wishlist']" />
  <x-ui.breadcrumb :items="['Beranda' => route('home'), 'Profil' => route('profile'), 'Ubah profil']" />
--}}
@props(['items' => []])
@php
    $crumbs = [];
    foreach ($items as $key => $value) {
        $crumbs[] = is_string($key) ? ['label' => $key, 'url' => $value] : ['label' => $value, 'url' => null];
    }
@endphp
<nav aria-label="Jejak halaman" {{ $attributes->merge(['class' => 'mb-2 text-sm text-soft']) }}>
    @foreach ($crumbs as $crumb)
        @if ($loop->last || ! $crumb['url'])
            <span @if ($loop->last) aria-current="page" @endif class="break-words">{{ $crumb['label'] }}</span>
        @else
            <a href="{{ $crumb['url'] }}" class="hover:text-fg hover:underline">{{ $crumb['label'] }}</a>
        @endif
        @unless ($loop->last)
            <span aria-hidden="true">&gt;</span>
        @endunless
    @endforeach
</nav>
