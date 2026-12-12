{{--
  Checkout langkah 1: pilih metode pembayaran.
  ROUTE : checkout.payment (GET /checkout/payment)
  DATA  : $items (item keranjang), $total, $methods (kode => label/hint), $selected, $buyer
  Form GET ke checkout.review. Pembayaran sebenarnya diselesaikan di popup Midtrans (halaman status).
--}}
@extends('layouts.checkout')
@section('title', 'Checkout: Payment method')
@section('content')
    <x-ui.breadcrumb :items="['Home' => route('home'), 'Cart' => route('cart'), 'Payment']" />
    <x-checkout.stepper :step="1" />

    <h1 class="mb-4 text-2xl font-black md:text-3xl">Choose a payment method</h1>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <form method="GET" action="{{ route('checkout.review') }}" class="min-w-0">
            <x-ui.panel>
                <p class="mb-3 text-sm text-muted">
                    Paying as <span class="font-bold text-fg">{{ $buyer->name }}</span> ({{ $buyer->email }}).
                    Your payment is completed securely on Midtrans.
                </p>
                <div class="space-y-2.5">
                    @foreach ($methods as $code => $method)
                        <x-checkout.payment-option :value="$code" :label="$method['label']" :hint="$method['hint']" :checked="$code === $selected" />
                    @endforeach
                </div>
            </x-ui.panel>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <x-ui.button :href="route('cart')" variant="ghost">Back to cart</x-ui.button>
                <x-ui.button type="submit">Continue to review</x-ui.button>
            </div>
        </form>

        <div class="lg:sticky lg:top-24">
            <x-checkout.order-summary :items="$items" :total="$total" />
        </div>
    </div>
@endsection
