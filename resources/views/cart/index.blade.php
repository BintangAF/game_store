{{-- Keranjang ala Steam. Data: $items (tiap item punya ->game), $total. --}}
@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
    <x-ui.breadcrumb :items="['Beranda' => route('home'), 'Keranjang ('.count($items).' game)']" />

    <h1 class="mb-4 text-2xl font-black md:text-3xl">Keranjang Belanja ({{ count($items) }} game)</h1>

    @if (count($items))
        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20.25rem]">
            <div class="min-w-0">
                <div class="space-y-3">
                    @foreach ($items as $item)
                        <x-cart.item :item="$item" />
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <x-ui.button :href="route('search')" variant="ghost">Lanjut belanja</x-ui.button>
                    <x-ui.button :href="route('checkout.payment')">Lanjut ke pembayaran</x-ui.button>

                    <form method="POST" action="{{ route('cart.clear') }}" class="ml-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-soft underline hover:text-fg">Hapus semua</button>
                    </form>
                </div>
            </div>

            <x-cart.summary :items="$items" :total="$total" />
        </div>
    @else
        <x-ui.empty-state title="Keranjang kosong" message="Tambahkan game dari halaman detail." :href="route('search')" action="Cari game" />
    @endif
@endsection
