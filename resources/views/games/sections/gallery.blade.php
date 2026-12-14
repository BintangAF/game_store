{{--
  Galeri ala Steam: layar utama 16:9 dan deretan thumbnail yang bisa digeser.
  Data: $game->preview_video_path (opsional, jadi slide pertama), $game->cover_image_path (poster video),
        $game->images (image_path, sort_order). JS: gallery.
--}}
@php
    $videoPath = $game->preview_video_path ?? null;
    $poster = ($game->cover_image_path ?? null) ? Storage::url($game->cover_image_path) : null;

    $slides = collect();
    if ($videoPath) {
        $slides->push(['type' => 'video']);
    }
    foreach (($game->images ?? collect())->values() as $image) {
        $slides->push(['type' => 'image', 'image' => $image]);
    }
    if ($slides->isEmpty()) {
        $slides->push(['type' => 'image', 'image' => null]); // placeholder jujur bila belum ada gambar
    }
@endphp
<div data-js="gallery">
    @foreach ($slides as $i => $slide)
        <div data-gallery-slide="{{ $i }}" class="aspect-video overflow-hidden rounded-sm border border-line bg-black {{ $i === 0 ? '' : 'hidden' }}">
            @if ($slide['type'] === 'video')
                <video controls playsinline preload="metadata" width="1280" height="720"
                       @if ($poster) poster="{{ $poster }}" @endif
                       aria-label="Preview video for {{ $game->game_title }}"
                       class="size-full bg-black object-contain">
                    <source src="{{ Storage::url($videoPath) }}" type="video/mp4">
                    Your browser does not support the video player.
                </video>
            @elseif ($slide['image'] && $slide['image']->image_path)
                <img src="{{ Storage::url($slide['image']->image_path) }}" width="1280" height="720"
                     alt="{{ $game->game_title }}, image {{ $i + 1 }}"
                     @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif
                     class="size-full object-cover">
            @else
                <x-ui.placeholder :hue="($game->game_id * 47 + $i * 30) % 360" :label="$game->game_title" class="h-full w-full" />
            @endif
        </div>
    @endforeach

    @if ($slides->count() > 1)
        <div class="mt-2.5 flex items-center gap-2">
            {{-- Tombol geser tampil hanya bila thumbnail melebihi lebar deretan (diatur gallery.js) --}}
            <button type="button" data-gallery-prev hidden aria-label="Scroll thumbnails left"
                    class="size-11 shrink-0 items-center justify-center rounded-sm bg-fg/8 text-fg transition hover:bg-fg/16 disabled:cursor-not-allowed disabled:opacity-40 [&:not([hidden])]:flex">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>

            <div data-gallery-strip class="flex min-w-0 flex-1 gap-2 overflow-x-auto pb-1 [scrollbar-width:thin]">
                @foreach ($slides as $i => $slide)
                    <button type="button" data-gallery-thumb="{{ $i }}" aria-pressed="false"
                            aria-label="{{ $slide['type'] === 'video' ? 'Preview video' : 'Image '.($i + 1) }}"
                            class="relative aspect-video w-24 sm:w-32 shrink-0 overflow-hidden rounded-sm border-2 border-transparent opacity-70 transition hover:opacity-100">
                        @if ($slide['type'] === 'video')
                            @if ($poster)
                                <img src="{{ $poster }}" alt="" width="128" height="72" loading="lazy" class="size-full object-cover">
                            @else
                                <x-ui.placeholder :hue="($game->game_id * 47) % 360" class="h-full w-full" />
                            @endif
                            {{-- Ikon putar: penanda bahwa thumbnail ini video, bukan gambar --}}
                            <span aria-hidden="true" class="absolute inset-0 flex items-center justify-center">
                                <span class="flex size-8 items-center justify-center rounded-full bg-black/70">
                                    <svg viewBox="0 0 24 24" class="ml-0.5 size-4 text-fg" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                            </span>
                        @elseif ($slide['image'] && $slide['image']->image_path)
                            <img src="{{ Storage::url($slide['image']->image_path) }}" alt="" width="128" height="72" loading="lazy" class="size-full object-cover">
                        @else
                            <x-ui.placeholder :hue="($game->game_id * 47 + $i * 30) % 360" class="h-full w-full" />
                        @endif
                    </button>
                @endforeach
            </div>

            <button type="button" data-gallery-next hidden aria-label="Scroll thumbnails right"
                    class="size-11 shrink-0 items-center justify-center rounded-sm bg-fg/8 text-fg transition hover:bg-fg/16 disabled:cursor-not-allowed disabled:opacity-40 [&:not([hidden])]:flex">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>
    @endif
</div>
