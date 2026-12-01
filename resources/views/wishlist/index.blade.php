{{-- Wishlist. Data: $wishlist (game dari tabel wishlists). --}}
@extends('layouts.app')
@section('title', 'Wishlist')
@section('content')
    <x-ui.breadcrumb :items="['Home' => route('home'), 'Wishlist']" />
    <h1 class="mb-1 text-2xl font-black">Wishlist</h1>
    <p class="mb-4 text-sm text-muted">Games you saved to buy later.</p>

    @if (count($wishlist))
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ($wishlist as $game)
                <div>
                    <x-game.card :game="$game" :wish="false" />
                    <form method="POST" action="{{ route('wishlist.destroy', $game->game_id) }}" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <x-ui.button type="submit" variant="danger" size="sm" block>Remove from wishlist</x-ui.button>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <x-ui.empty-state title="Your wishlist is empty" message="Use the wishlist button on a game's detail page." :href="route('search')" action="Browse games" />
    @endif
@endsection
