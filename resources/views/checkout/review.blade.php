{{--
  Checkout langkah 2: tinjau pesanan, lalu bayar.
  ROUTE : checkout.review (GET /checkout/review)
  DATA  : $items, $total, $method (->code, ->label)
  Form POST ke checkout.store: membuat order "pending" + Snap token, lalu pindah ke halaman status.
--}}
@extends('layouts.checkout')
@section('title', 'Checkout: Review')
@section('content')
    <x-ui.breadcrumb :items="['Home' => route('home'), 'Cart' => route('cart'), 'Payment' => route('checkout.payment', ['payment_method' => $method->code]), 'Review']" />
    <x-checkout.stepper :step="2" />

    <h1 class="mb-4 text-2xl font-black md:text-3xl">Review your order</h1>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="min-w-0 space-y-4">
            <x-ui.panel>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-accent-2">Payment method</p>
                        <p class="mt-0.5 text-base font-black">{{ $method->label }}</p>
                    </div>
                    <x-ui.button :href="route('checkout.payment', ['payment_method' => $method->code])" variant="ghost" size="sm">Change</x-ui.button>
                </div>
            </x-ui.panel>

            <x-checkout.order-summary :items="$items" :total="$total" />

            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <input type="hidden" name="payment_method" value="{{ $method->code }}">

                <label class="flex items-start gap-2.5 text-sm text-muted">
                    <input type="checkbox" name="agree" value="1" required @checked(old('agree')) class="mt-0.5 size-4 shrink-0 accent-accent">
                    <span>I confirm the games and total above. Purchased games are added to my collection once the payment is confirmed.</span>
                </label>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <x-ui.button :href="route('checkout.payment', ['payment_method' => $method->code])" variant="ghost">Back</x-ui.button>
                    <x-ui.button type="submit" variant="buy">Pay Rp {{ number_format($total, 0, '.', ',') }}</x-ui.button>
                </div>
            </form>
        </div>
    </div>
@endsection
