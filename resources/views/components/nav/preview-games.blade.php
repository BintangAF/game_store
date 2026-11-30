{{-- Deretan pratinjau game di panel menu: cover, judul, harga. <x-nav.preview-games title="Rilisan terbaru" :games="$navMenu['newest']" /> --}}
@props(['games' => [], 'title'])
<div {{ $attributes->class('min-w-0 flex-1') }}>
    <p class="mb-3 text-xs font-extrabold uppercase tracking-[2px] text-soft">{{ $title }}</p>
    @if (count($games))
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($games as $game)
                <a href="{{ route('games.show', $game->game_id) }}" class="block rounded-lg p-1.5 transition duration-150 hover:scale-[0.98] hover:bg-fg/8">
                    <x-game.cover :game="$game" class="aspect-video w-full rounded-md" />
                    <p class="mt-2 truncate text-sm font-bold">{{ $game->game_title }}</p>
                    <x-game.price :game="$game" class="[&_span]:text-sm" />
                </a>
            @endforeach
        </div>
    @else
        <p class="text-sm text-soft">Belum ada game.</p>
    @endif
</div>
