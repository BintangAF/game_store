@props(['game', 'class' => '', 'full' => false, 'eager' => false])
@if (($game->cover_image_path ?? null) && Storage::disk('public')->exists($game->cover_image_path))
    <img src="{{ $full ? Storage::url($game->cover_image_path) : \App\Support\Thumbnail::url($game->cover_image_path, 'card') }}" alt="{{ $game->game_title }}" loading="{{ $eager ? 'eager' : 'lazy' }}" @if ($eager) fetchpriority="high" @endif {{ $attributes->merge(['class' => $class.' object-cover text-transparent']) }}>
@else
    <x-ui.placeholder :hue="($game->game_id * 47) % 360" :label="$game->game_title" :class="$class" />
@endif
