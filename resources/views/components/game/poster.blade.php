{{-- Kartu gambar saja (gaya Steam): hanya cover, tanpa judul/tag/harga. Info ada di tooltip hover. Klik = ke detail game. --}}
@props(['game'])
<a data-game-tip href="{{ route('games.show', $game->game_id) }}" aria-label="{{ $game->game_title }}"
   class="group block overflow-hidden border border-line shadow-elev transition duration-300 hover:-translate-y-1 hover:border-line-accent">
    <div class="aspect-video overflow-hidden">
        <x-game.cover :game="$game" class="h-full w-full transition duration-500 group-hover:scale-105" />
    </div>
    <x-game.tooltip :game="$game" />
</a>