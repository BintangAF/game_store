{{-- <x-ui.chip kind="category|tag" :slug="..."> klik = cari game, tone="os" untuk chip OS --}}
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
