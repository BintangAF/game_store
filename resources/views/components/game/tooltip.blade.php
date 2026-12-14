{{--
  Isi tooltip saat kursor di atas kartu game (desktop). Taruh di dalam kartu yang punya atribut data-game-tip.
  JS: resources/js/modules/game-tip.js membaca <template> ini dan menampilkannya di sebelah kartu.
--}}
@props(['game'])
@php
    $average = $game->reviews_avg_star ?? null;
    $count = $game->reviews_count ?? 0;
    // Warna sama dengan x-game.verdict: hijau = positif, kuning = beragam, pink = negatif.
    [$verdict, $verdictTone] = match (true) {
        $count === 0 => ['No reviews yet', 'text-soft'],
        $average >= 4.5 => ['Very Positive', 'text-buy'],
        $average >= 3.5 => ['Positive', 'text-buy'],
        $average >= 2.5 => ['Mixed', 'text-star'],
        default => ['Negative', 'text-accent'],
    };
@endphp
<template data-game-tip-content>
    <h4 class="text-fg font-extrabold">{{ $game->game_title }}</h4>
    <p class="text-xs text-soft">Released: {{ \Illuminate\Support\Carbon::parse($game->release_date)->format('d M Y') }}</p>
    {{-- Bingkai video pratinjau (path dari kolom games.preview_video_path). Kosong -> pakai gambar sampul. --}}
    <div class="mt-3 aspect-video overflow-hidden rounded-sm border border-line bg-base">
        @if ($game->preview_video_path)
            <video data-game-tip-video muted loop playsinline preload="none"
                   poster="{{ $game->cover_image_path ? \Illuminate\Support\Facades\Storage::url($game->cover_image_path) : '' }}"
                   class="size-full object-cover">
                <source src="{{ \Illuminate\Support\Facades\Storage::url($game->preview_video_path) }}" type="video/mp4">
            </video>
        @elseif ($game->cover_image_path)
            <img src="{{ \Illuminate\Support\Facades\Storage::url($game->cover_image_path) }}" alt="" class="size-full object-cover">
        @endif
    </div>
    <div class="mt-3 rounded-sm border border-line bg-fg/5 p-2.5 text-sm">
        <p class="text-xs text-soft">Overall User Reviews</p>
        <p><span class="font-bold {{ $verdictTone }}">{{ $verdict }}</span> @if ($count > 0)<span class="text-soft">({{ $count }} {{ Str::plural('review', $count) }})</span>@endif</p>
    </div>
    <p class="mt-3 text-xs text-soft">User tags:</p>
    <div class="mt-1 flex flex-wrap gap-1.5">
        @foreach (($game->categories ?? collect())->take(2) as $category)
            <x-ui.chip>{{ $category->category_name }}</x-ui.chip>
        @endforeach
        @foreach (($game->tags ?? collect())->take(4) as $tag)
            <x-ui.chip>{{ $tag->tag_name }}</x-ui.chip>
        @endforeach
    </div>
</template>
