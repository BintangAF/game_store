{{-- Poster: gambar saja + tombol harga di bawahnya. Info lengkap ada di tooltip hover. Klik = ke detail game. --}}
@props(['game'])
<div data-game-tip class="group flex flex-col transition duration-300 hover:-translate-y-1">
    <a href="{{ route('games.show', $game->game_id) }}" aria-label="{{ $game->game_title }}"
       class="block overflow-hidden border border-line shadow-elev transition duration-300 group-hover:border-line-accent">
        <div class="aspect-video overflow-hidden">
            <x-game.cover :game="$game" class="h-full w-full transition duration-500 group-hover:scale-105" />
        </div>
    </a>

    {{-- Tombol harga di bawah gambar --}}
    <a href="{{ route('games.show', $game->game_id) }}"
       class="mt-1.5 flex items-center justify-end self-end rounded-sm bg-header-top px-2 py-1 transition hover:ring-1 hover:ring-line-accent">
        <x-game.price :game="$game" class="justify-end [&_span]:text-[14px]" />
    </a>

    <x-game.tooltip :game="$game" />
</div>