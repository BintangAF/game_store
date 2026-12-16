@props(['game', 'class' => '', 'full' => false])
@if ($game->cover_image_path ?? null)
    <img src="{{ $full ? Storage::url($game->cover_image_path) : \App\Support\Thumbnail::url($game->cover_image_path, 'card') }}" alt="{{ $game->game_title }}" loading="lazy" {{ $attributes->merge(['class' => $class.' object-cover']) }}>
@else
    <x-ui.placeholder :hue="($game->game_id * 47) % 360" :label="$game->game_title" :class="$class" />
@endif
