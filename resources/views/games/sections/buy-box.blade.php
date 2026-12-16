@php
    $isOwned = $owned ?? false;
    $isFree = \App\Http\Controllers\CartController::unitPrice($game) <= 0;
    $claimIcon = '<svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>';
    $downloadUrl = ($game->game_file_path ?? null) ? \Illuminate\Support\Facades\Storage::url($game->game_file_path) : null;
    $downloadIcon = '<svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>';
@endphp
<x-ui.panel id="buy">
    @if ($game->is_active)
        <h2 class="break-words text-xl font-black">{{ $isOwned ? 'You own '.$game->game_title : 'Buy '.$game->game_title }}</h2>
    @else
        <h2 class="break-words text-xl font-black">{{ $isOwned ? 'You own '.$game->game_title : $game->game_title }}</h2>
    @endif

    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">        
        <div class="sm:min-w-0">
            @unless ($game->is_active)
                <div class="px-3 py-2 text-md text-orange-400 sm:justify-end">
                    This game is currently unavailable for purchase.
                </div>
            @else
                @unless ($isOwned)
                    @if ($wishlisted ?? false)
                        <form method="POST" action="{{ route('wishlist.destroy', $game->game_id) }}">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="ghost" class="w-full sm:w-auto">Remove from wishlist</x-ui.button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('wishlist.store') }}">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                            <x-ui.button type="submit" variant="ghost" class="w-full sm:w-auto">Add to wishlist</x-ui.button>
                        </form>
                    @endif
                @endunless
            @endunless
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            @if ($game->is_active)
                @unless ($isOwned)
                    <x-game.price :game="$game" class="rounded-sm bg-deep px-3 py-2 text-lg sm:justify-end" />
                @endunless
            @endif

            @if ($isOwned)
                <form action="{{ route('download', $game->slug) }}" method="GET">
                    @csrf
                    @if ($downloadUrl)
                        <x-ui.button type="submit" variant="buy" class="w-full sm:w-auto">{!! $downloadIcon !!} Download</x-ui.button>
                    @else
                        <x-ui.button type="button" disabled title="Game file not available yet" variant="buy" class="w-full sm:w-auto">{!! $downloadIcon !!} Download</x-ui.button>
                    @endif
                </form>                

                {{-- @if ($downloadUrl)
                    <x-ui.button :href="$downloadUrl" download variant="buy" class="w-full sm:w-auto">{!! $downloadIcon !!} Download</x-ui.button>
                @else
                    <x-ui.button type="button" disabled title="Game file not available yet" variant="buy" class="w-full sm:w-auto">{!! $downloadIcon !!} Download</x-ui.button>
                @endif --}}
            @else
                @if ($game->is_active)                    
                    @if ($isFree)
                        <form method="POST" action="{{ route('games.claim') }}">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                            <x-ui.button type="submit" variant="buy" class="w-full sm:w-auto">{!! $claimIcon !!} Claim</x-ui.button>
                        </form>
                    @elseif ($inCart ?? false)
                        <x-ui.button :href="route('cart')" variant="outline" class="w-full sm:w-auto">In cart, view cart</x-ui.button>
                    @else
                        <form method="POST" action="{{ route('cart.store') }}">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                            <x-ui.button type="submit" variant="buy" class="w-full sm:w-auto">Add to cart</x-ui.button>
                        </form>
                    @endif
                @endif
            @endif
        </div>        
    </div>
</x-ui.panel>
