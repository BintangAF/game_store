{{-- <x-ui.badge tone="accent|green|muted">-30%</x-ui.badge> --}}
@props(['tone' => 'accent'])
@php
    $tones = [
        'accent' => 'border-accent/40 bg-accent/22 text-accent-soft',
        'green' => 'border-buy/60 bg-buy/15 text-buy',
        'muted' => 'border-line bg-fg/7 text-muted',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex w-fit items-center rounded-full border px-2.5 py-0.5 text-[0.7rem] font-extrabold uppercase tracking-wider '.($tones[$tone] ?? $tones['accent'])]) }}>{{ $slot }}</span>
