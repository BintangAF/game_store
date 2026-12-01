{{-- Penilaian ulasan dalam kata, seperti Steam. <x-game.verdict :average="$game->reviews_avg_star" :count="$game->reviews_count" />
     Warna dipilih yang lolos kontras di latar gelap: hijau = positif, kuning = beragam, pink = negatif. --}}
@props(['average' => null, 'count' => 0])
@php
    $count = (int) $count;
    [$label, $tone] = match (true) {
        $count === 0 => ['No reviews yet', 'text-soft'],
        $average >= 4.5 => ['Very Positive', 'text-buy'],
        $average >= 3.5 => ['Positive', 'text-buy'],
        $average >= 2.5 => ['Mixed', 'text-star'],
        default => ['Negative', 'text-accent'],
    };
@endphp
<span {{ $attributes }}>
    <span class="font-bold {{ $tone }}">{{ $label }}</span>
    @if ($count > 0)
        <span class="text-soft">({{ number_format($count) }} {{ Str::plural('review', $count) }})</span>
    @endif
</span>
