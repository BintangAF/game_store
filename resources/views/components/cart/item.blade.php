@props(['item'])
@php $game = $item->game; @endphp
<div class="flex flex-col gap-3 rounded-md border border-line bg-panel p-4 shadow-elev backdrop-blur-md sm:flex-row sm:gap-4">
    <a href="{{ route('games.show', $game->slug) }}" class="block shrink-0 sm:w-52">
        <x-game.cover :game="$game" class="w-full rounded-sm max-sm:aspect-[460/215] sm:aspect-video" />
    </a>

    <div class="flex min-w-0 flex-1 flex-col justify-between gap-3">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
            <div class="min-w-0">
                <a href="{{ route('games.show', $game->slug) }}" class="break-words text-lg font-black hover:text-accent-2">{{ $game->game_title }}</a>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach (($game->categories ?? collect())->take(3) as $category)
                        <x-ui.chip kind="category" :slug="$category->slug">{{ $category->category_name }}</x-ui.chip>
                    @endforeach
                </div>
            </div>
            <x-game.price :game="$game" class="shrink-0 justify-end max-sm:self-end" />
        </div>

        <div class="flex items-center justify-between gap-3 text-xs text-soft sm:justify-end">
            <a href="{{ route('games.show', $game->slug) }}" class="underline hover:text-fg">View game</a>
            <span aria-hidden="true" class="max-sm:hidden">|</span>
            <form method="POST" action="{{ route('cart.destroy', $game->slug) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="underline hover:text-fg">Remove</button>
            </form>
        </div>
    </div>
</div>
