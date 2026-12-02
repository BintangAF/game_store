{{-- Keranjang ala Steam. Data: $items (tiap item punya ->game), $total. --}}
@extends('layouts.app')
@section('title', 'Cart')
@section('content')
    <x-ui.breadcrumb :items="['Home' => route('home'), 'Cart ('.count($items).' '.Str::plural('game', count($items)).')']" />

    <h1 class="mb-4 text-2xl font-black md:text-3xl">Shopping Cart ({{ count($items) }} {{ Str::plural('game', count($items)) }})</h1>

    @if (count($items))
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20.25rem]">
            <div class="min-w-0">
                <div class="space-y-3">
                    @foreach ($items as $item)
                        <x-cart.item :item="$item" />
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <x-ui.button :href="route('search')" variant="ghost">Continue shopping</x-ui.button>
                    <x-ui.button :href="route('checkout.payment')">Proceed to payment</x-ui.button>

                    <form method="POST" action="{{ route('cart.clear') }}" class="ml-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-soft underline hover:text-fg">Remove all</button>
                    </form>
                </div>
            </div>

            <x-cart.summary :items="$items" :total="$total" />
        </div>
    @else
        <x-ui.empty-state title="Your cart is empty" message="Add games from a game's detail page." :href="route('search')" action="Browse games" />
    @endif
@endsection
