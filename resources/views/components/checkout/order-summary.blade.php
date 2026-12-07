{{-- Ringkasan pesanan. $items = item keranjang (harga dari game) atau OrderItem (harga saat beli). --}}
@props(['items', 'total'])
<x-ui.panel>
    <h2 class="mb-2 text-sm font-extrabold uppercase tracking-wider text-accent-2">Order summary</h2>
    <ul class="divide-y divide-line">
        @foreach ($items as $item)
            @php
                $game = $item->game;
                $price = $item instanceof \App\Models\OrderItem
                    ? (float) $item->price_at_purchase
                    : ($game ? \App\Http\Controllers\CartController::unitPrice($game) : 0);
            @endphp
            <li class="flex items-center gap-3 py-2.5">
                @if ($game)
                    <x-game.cover :game="$game" class="aspect-video w-24 shrink-0 rounded-sm" />
                @endif
                <span class="min-w-0 flex-1 break-words text-sm font-bold">{{ $game?->game_title ?? 'Game #'.$item->game_id }}</span>
                <span class="shrink-0 text-sm font-black">{{ $price > 0 ? 'Rp '.number_format($price, 0, '.', ',') : 'Free' }}</span>
            </li>
        @endforeach
    </ul>
    <div class="mt-2 flex items-center justify-between border-t border-line pt-3">
        <span class="text-sm text-soft">Total</span>
        <span class="text-xl font-black">Rp {{ number_format($total, 0, '.', ',') }}</span>
    </div>
</x-ui.panel>
