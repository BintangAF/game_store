{{-- <x-game.rating :average="$game->reviews_avg_star" :count="$game->reviews_count" /> --}}
@props(['average' => null, 'count' => 0])
<p {{ $attributes->merge(['class' => 'flex items-center gap-1.5 text-sm text-soft']) }}>
    @if ($count > 0)
        <span class="inline-flex items-center gap-1 font-bold leading-none text-star"><x-ui.icon name="star" fill class="size-4 shrink-0 drop-shadow-[0_1px_3px_rgb(0_0_0/0.85)]" /> {{ number_format($average, 1, '.', ',') }}</span>
        <span class="leading-none">({{ $count }} {{ Str::plural('review', $count) }})</span>
    @else
        No reviews yet
    @endif
</p>