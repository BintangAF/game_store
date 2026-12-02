@extends('layouts.checkout')
@section('title', 'Checkout: Review Pesanan')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4">
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6 text-white space-y-6">
        <h1 class="text-xl font-bold border-b border-slate-700 pb-4">Review Pesanan</h1>

        <div class="space-y-3">
            @foreach ($items as $item)
                <div class="flex justify-between text-sm border-b border-slate-800 pb-2">
                    <span>{{ $item->game->game_title ?? $item->game->title ?? 'Game #' . $item->game_id }}</span>
                    <span class="font-medium">Rp {{ number_format($item->game->game_price, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <div class="space-y-2 text-sm text-slate-300 pt-2">
            <div class="flex justify-between">
                <span>Metode Pembayaran</span>
                <span class="font-medium text-white">{{ $paymentMethod->label }}</span>
            </div>
            <div class="flex justify-between text-base font-bold text-white pt-2 border-t border-slate-700">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="payment_method" value="{{ $paymentMethod->code }}">

            <label class="flex items-start gap-2 text-sm text-slate-300 cursor-pointer">
                <input type="checkbox" name="agree" value="1" required class="mt-1 accent-indigo-500">
                <span>Saya menyetujui pesanan ini dan siap melanjutkan ke pembayaran Midtrans.</span>
            </label>

            <button type="submit" class="w-full px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                Buat Pesanan & Lanjut Bayar
            </button>
        </form>
    </div>
</div>
@endsection