{{-- Satu item keranjang ala Steam. $item->game adalah objek game. --}}
@props(['item'])
@php $game = $item->game; @endphp
<div class="flex flex-col gap-4 rounded-md border border-line bg-panel p-4 shadow-elev backdrop-blur-md sm:flex-row">
    <a href="{{ route('games.show', $game->game_id) }}" class="block shrink-0 sm:w-52">
        <x-game.cover :game="$game" class="aspect-video w-full rounded-sm" />
    </a>

    <div class="flex min-w-0 flex-1 flex-col justify-between gap-3">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <a href="{{ route('games.show', $game->game_id) }}" class="break-words text-lg font-black hover:text-accent-2">{{ $game->game_title }}</a>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach (($game->categories ?? collect())->take(3) as $category)
                        <x-ui.chip kind="category" :id="$category->category_id">{{ $category->category_name }}</x-ui.chip>
                    @endforeach
                </div>
            </div>
            <x-game.price :game="$game" class="shrink-0 justify-end" />
        </div>

        <div class="flex items-center justify-end gap-3 text-xs text-soft">
            <a href="{{ route('games.show', $game->game_id) }}" class="underline hover:text-fg">Lihat game</a>
            <span aria-hidden="true">|</span>
            <form method="POST" action="{{ route('cart.destroy', $game->game_id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="underline hover:text-fg">Hapus</button>
            </form>
        </div>
    </div>
</div>
