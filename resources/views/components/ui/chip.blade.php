{{--
  <x-ui.chip>Teks</x-ui.chip>                                  -> chip biasa
  <x-ui.chip kind="category" :slug="$category->slug">..        -> klik = cari game dengan kategori itu
  <x-ui.chip kind="tag" :slug="$tag->slug">..                  -> klik = cari game dengan tag itu
  tone="os" khusus chip sistem operasi. Kategori dan tag sama-sama tampil abu-abu.
--}}
@props(['href' => null, 'tone' => 'tag', 'kind' => null, 'slug' => null])
@php
    $href = $href ?? ($kind && $slug ? route('search', [$kind => $slug]) : null);
    $tones = [
        'tag' => 'border-line bg-fg/10 text-muted hover:bg-fg/15 hover:text-fg',
        'os' => 'border-accent/30 bg-accent/14 text-accent-soft',
    ];
    $classes = 'inline-flex items-center rounded-none border px-3 py-1 text-xs font-bold transition '.($tones[$tone] ?? $tones['tag']);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <span {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</span>
@endif
