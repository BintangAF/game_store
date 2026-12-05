{{-- Riwayat transaksi: SATU KARTU PER ORDER (bukan lagi digabung). Data: $orders (paginator; tiap order punya items.game). --}}
@php
    $statuses = [
        'pending' => ['Pending', 'bg-star/20 text-star'],
        'paid' => ['Paid', 'bg-buy/20 text-buy'],
        'failed' => ['Failed', 'bg-accent/20 text-accent-soft'],
        'refunded' => ['Refunded', 'bg-fg/10 text-muted'],
    ];
@endphp
<div id="orders">
    <x-ui.section-title eyebrow="Transactions" title="Transaction history" />

    @forelse ($orders as $order)
        @php [$label, $tone] = $statuses[$order->status] ?? [$order->status, 'bg-fg/10 text-muted']; @endphp
        <x-ui.panel class="mb-3 p-0">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-4 py-3">
                <div>
                    <p class="text-sm font-black">Order #{{ $order->order_id }}</p>
                    <p class="text-xs text-soft">
                        {{ $order->created_at?->format('d M Y, H:i') }} &middot; {{ \App\Services\MidtransService::methodLabel($order->payment_method) }}
                    </p>
                </div>
                <span class="inline-block rounded-full px-2.5 py-0.5 text-[0.7rem] font-extrabold uppercase {{ $tone }}">{{ $label }}</span>
            </div>

            <ul class="divide-y divide-line px-4">
                @foreach ($order->items as $item)
                    <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                        <a href="{{ route('games.show', $item->game_id) }}" class="min-w-0 break-words hover:text-accent-2">{{ $item->game?->game_title ?? 'Game #'.$item->game_id }}</a>
                        <span class="shrink-0 text-muted">{{ (float) $item->price_at_purchase > 0 ? 'Rp '.number_format($item->price_at_purchase, 0, '.', ',') : 'Free' }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3">
                <p class="text-sm"><span class="text-soft">Total</span> <span class="ml-1 font-black">Rp {{ number_format($order->total_amount, 0, '.', ',') }}</span></p>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($order->status === 'pending')
                        <x-ui.button :href="route('checkout.status', ['order' => $order->order_id, 'pay' => 1])" variant="buy" size="sm">Pay now</x-ui.button>
                        <form method="POST" action="{{ route('checkout.cancel') }}" onsubmit="return confirm('Cancel this order?')">
                            @csrf
                            <input type="hidden" name="order" value="{{ $order->order_id }}">
                            <x-ui.button type="submit" variant="ghost" size="sm">Cancel</x-ui.button>
                        </form>
                    @elseif ($order->status === 'paid')
                        <x-ui.button :href="route('collection')" variant="ghost" size="sm">View collection</x-ui.button>
                    @elseif ($order->status === 'failed')
                        <x-ui.button :href="route('cart')" variant="ghost" size="sm">Back to cart</x-ui.button>
                    @endif
                </div>
            </div>
        </x-ui.panel>
    @empty
        <x-ui.panel class="py-8 text-center text-sm text-soft">No transactions yet.</x-ui.panel>
    @endforelse

    @if ($orders->hasPages())
        {{ $orders->links('partials.pagination') }}
    @endif
</div>
