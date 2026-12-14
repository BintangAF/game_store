{{--
  Checkout langkah 3: status pembayaran.
  ROUTE : checkout.status (GET /checkout/status?order=ID)
  DATA  : $order (items.game), $snapToken (hanya saat pending), $snapUrl, $clientKey, $autoPay, $methodLabel
  Status order: pending (menunggu / popup Midtrans), paid (game masuk koleksi), failed (batal/gagal), refunded.
--}}
@extends('layouts.checkout')
@section('title', 'Checkout: Status')
@section('content')
    @php
        $total = (float) $order->total_amount;
        $isPending = $order->status === 'pending';
    @endphp

    <x-ui.breadcrumb :items="['Home' => route('home'), 'Cart' => route('cart'), 'Status']" />
    <x-checkout.stepper :step="$order->status === 'paid' ? 4 : 3" />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="min-w-0 space-y-4">
            <x-ui.panel>
                @if ($order->status === 'paid')
                    <p class="text-xs font-extrabold uppercase tracking-wider text-buy">Payment received</p>
                    <h1 class="mt-1 text-2xl font-black">Thank you! Your games are ready.</h1>
                    <p class="mt-2 text-sm text-muted">They were added to your collection. You can download them from there.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <x-ui.button :href="route('collection')" variant="buy">Go to my collection</x-ui.button>
                        <x-ui.button :href="route('search')" variant="ghost">Keep shopping</x-ui.button>
                    </div>
                @elseif ($order->status === 'failed')
                    <p class="text-xs font-extrabold uppercase tracking-wider text-accent">Payment not completed</p>
                    <h1 class="mt-1 text-2xl font-black">This order was cancelled.</h1>
                    <p class="mt-2 text-sm text-muted">The payment failed, was cancelled, or expired. No games were added to your collection and you were not charged. Your cart still has your games, so you can try again.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <x-ui.button :href="route('cart')">Back to cart</x-ui.button>
                        <x-ui.button :href="route('profile')" variant="ghost">View transactions</x-ui.button>
                    </div>
                @elseif ($order->status === 'refunded')
                    <p class="text-xs font-extrabold uppercase tracking-wider text-soft">Refunded</p>
                    <h1 class="mt-1 text-2xl font-black">This order was refunded.</h1>
                    <p class="mt-2 text-sm text-muted">The games from this order were removed from your collection.</p>
                    <div class="mt-4"><x-ui.button :href="route('profile')" variant="ghost">View transactions</x-ui.button></div>
                @else
                    <p class="text-xs font-extrabold uppercase tracking-wider text-star">Waiting for payment</p>
                    <h1 class="mt-1 text-2xl font-black">Complete your payment</h1>
                    <p class="mt-2 text-sm text-muted">
                        The Midtrans payment window opens automatically. If you closed it, press the button below.
                        This page updates by itself as soon as the payment is confirmed.
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        @if ($snapToken)
                            <x-ui.button type="button" id="pay-button" variant="buy">Pay Rp {{ number_format($total, 0, '.', ',') }}</x-ui.button>
                        @else
                            <p class="text-sm text-accent">We could not prepare the payment window. Please reload this page.</p>
                        @endif
                        <form method="POST" action="{{ route('checkout.cancel') }}" onsubmit="return confirm('Cancel this order?')">
                            @csrf
                            <input type="hidden" name="order" value="{{ $order->order_id }}">
                            <x-ui.button type="submit" variant="ghost">Cancel order</x-ui.button>
                        </form>
                    </div>
                @endif
            </x-ui.panel>

            <x-ui.panel class="text-sm">
                <dl class="space-y-2">
                    <div class="flex justify-between gap-4"><dt class="text-soft">Order</dt><dd class="font-bold">#{{ $order->order_id }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-soft">Date</dt><dd>{{ $order->created_at?->format('d M Y, H:i') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-soft">Payment method</dt><dd>{{ $methodLabel }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-soft">Status</dt><dd class="font-bold uppercase">{{ $order->status }}</dd></div>
                </dl>
            </x-ui.panel>
        </div>

        <div class="lg:sticky lg:top-24">
            <x-checkout.order-summary :items="$order->items" :total="$total" />
        </div>
    </div>
@endsection

@if ($isPending && $snapToken)
    @push('scripts')
        <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
        <script>
            (function () {
                const token = @json($snapToken);
                const statusUrl = @json(route('checkout.status', ['order' => $order->order_id]));
                const syncUrl = @json(route('checkout.sync', ['order' => $order->order_id]));
                const button = document.getElementById('pay-button');
                let opened = false;

                const pay = () => {
                    if (opened || !window.snap) return;
                    opened = true;
                    window.snap.pay(token, {
                        // Hasil akhir selalu dikonfirmasi server (webhook / cek status), bukan dipercaya dari browser
                        onSuccess: () => { window.location.href = statusUrl; },
                        onPending: () => { window.location.href = statusUrl; },
                        onError: () => { window.location.href = statusUrl; },
                        onClose: () => { opened = false; },
                    });
                };

                button?.addEventListener('click', pay);
                @if ($autoPay)
                    window.addEventListener('load', pay);
                @endif

                // Selama menunggu (QRIS, Virtual Account, dll.) cek status tiap 5 detik; muat ulang bila sudah berubah
                let tries = 0;
                const timer = setInterval(async () => {
                    if (++tries > 120) return clearInterval(timer);
                    try {
                        const res = await fetch(syncUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' });
                        const data = await res.json();
                        if (data.status && data.status !== 'pending') {
                            clearInterval(timer);
                            window.location.href = statusUrl;
                        }
                    } catch (e) { /* abaikan, coba lagi */ }
                }, 5000);
            })();
        </script>
    @endpush
@endif
