@extends('layouts.checkout')
@section('title', 'Checkout: Status Pembayaran')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4">
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6 text-white space-y-5">
        <div class="flex items-center justify-between border-b border-slate-700 pb-4">
            <h1 class="text-xl font-bold">Order #{{ $order->order_id }}</h1>
            <span class="px-3 py-1 text-sm font-semibold rounded-full
                @if($order->status === 'paid') bg-green-600/20 text-green-400
                @elseif($order->status === 'failed') bg-red-600/20 text-red-400
                @else bg-yellow-600/20 text-yellow-400 @endif">
                {{ strtoupper($order->status) }}
            </span>
        </div>

        <div class="space-y-2 text-sm text-slate-300">
            <div class="flex justify-between">
                <span>Metode Pembayaran</span>
                <span class="font-medium text-white uppercase">{{ $order->payment_method }}</span>
            </div>
            <div class="flex justify-between">
                <span>Total Tagihan</span>
                <span class="font-bold text-white text-base">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </span>
            </div>
        </div>

        @if ($order->status === 'pending' && !empty($snapToken))
            <div class="pt-4">
                <button id="pay-button" class="w-full px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                    Bayar Sekarang dengan Midtrans
                </button>
            </div>

            <script src="https://app.sandbox.midtrans.com/snap/snap.js"
                    data-client-key="{{ config('services.midtrans.client_key') }}"></script>
            <script>
                document.getElementById('pay-button').addEventListener('click', function () {
                    window.snap.pay('{{ $snapToken }}', {
                        onSuccess: function (result) {
                            window.location.href = "{{ route('checkout.status', ['order' => $order->order_id, 'check_payment' => 1]) }}";
                        },
                        onPending: function (result) {
                            alert('Pembayaran masih menunggu diselesaikan.');
                        },
                        onError: function (result) {
                            alert('Pembayaran gagal!');
                        }
                    });
                });
            </script>
        @elseif ($order->status === 'paid')
            <div class="p-4 bg-green-600/10 border border-green-500/30 rounded-lg text-green-300 text-sm">
                Pembayaran berhasil! Terima kasih sudah berbelanja.
            </div>
        @elseif ($order->status === 'failed')
            <div class="p-4 bg-red-600/10 border border-red-500/30 rounded-lg text-red-300 text-sm">
                Pembayaran gagal atau dibatalkan. Silakan coba lagi.
            </div>
        @endif
    </div>
</div>
@endsection