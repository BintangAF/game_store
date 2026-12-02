@extends('layouts.checkout')
@section('title', 'Checkout: Metode Pembayaran')

@section('content')
<div class="max-w-xl mx-auto py-10 px-4">
    <div class="bg-slate-900 border border-slate-700 rounded-xl p-6 text-white space-y-6">
        <div class="border-b border-slate-700 pb-4">
            <h1 class="text-xl font-bold">Pilih Metode Pembayaran</h1>
            <p class="text-sm text-slate-400 mt-1">Pembeli: {{ $buyer->name }} ({{ $buyer->email }})</p>
        </div>

        <form action="{{ route('checkout.review') }}" method="GET" class="space-y-4">
            <div class="space-y-3">
                @foreach ($paymentMethods as $code => $label)
                    <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-700 bg-slate-800/60 hover:border-indigo-500 cursor-pointer">
                        <input type="radio" name="payment_method" value="{{ $code }}" {{ $loop->first ? 'checked' : '' }} class="accent-indigo-500">
                        <span class="font-medium">{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="w-full px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition cursor-pointer">
                Lanjut ke Review Pesanan
            </button>
        </form>
    </div>
</div>
@endsection