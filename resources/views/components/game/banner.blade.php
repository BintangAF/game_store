@props(['game', 'class' => '', 'eager' => false])
@if (($game->banner_image_path ?? null) && Storage::disk('public')->exists($game->banner_image_path))
    <picture class="{{ $class }}">
        @if ($game->cover_image_path && Storage::disk('public')->exists($game->cover_image_path))
            <source media="(min-width: 768px)" srcset="{{ Storage::url($game->banner_image_path) }}">
            <img src="{{ Storage::url($game->cover_image_path) }}" alt="{{ $game->game_title }}" loading="{{ $eager ? 'eager' : 'lazy' }}" @if ($eager) fetchpriority="high" @endif class="size-full object-cover text-transparent">
        @else
            <img src="{{ Storage::url($game->banner_image_path) }}" alt="{{ $game->game_title }}" loading="{{ $eager ? 'eager' : 'lazy' }}" @if ($eager) fetchpriority="high" @endif class="size-full object-cover text-transparent">
        @endif
    </picture>
@else
    <x-game.cover :game="$game" :full="true" :eager="$eager" :class="$class" />
@endif
