@props(['game', 'class' => ''])
@if ($game->banner_image_path ?? null)
    <picture class="{{ $class }}">
        @if ($game->cover_image_path)
            <source media="(min-width: 768px)" srcset="{{ Storage::url($game->banner_image_path) }}">
            <img src="{{ Storage::url($game->cover_image_path) }}" alt="{{ $game->game_title }}" loading="lazy" class="size-full object-cover">
        @else
            <img src="{{ Storage::url($game->banner_image_path) }}" alt="{{ $game->game_title }}" loading="lazy" class="size-full object-cover">
        @endif
    </picture>
@else
    <x-game.cover :game="$game" :full="true" :class="$class" />
@endif
