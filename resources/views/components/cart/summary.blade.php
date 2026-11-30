{{-- Ringkasan keranjang ala Steam. $total berupa angka (rupiah). --}}
@props(['items', 'total'])
<x-ui.panel class="lg:sticky lg:top-36">
    <div class="flex items-center justify-between gap-3 text-sm">
        <span class="text-soft">Jumlah game</span>
        <span>{{ count($items) }}</span>
    </div>
    <div class="mt-3 flex items-center justify-between gap-3 border-t border-line pt-3">
        <span class="text-sm font-bold">Perkiraan total</span>
        <span class="text-lg font-black">Rp {{ number_format($total, 0, ',', '.') }}</span>
    </div>
    <x-ui.button :href="route('checkout.payment')" block class="mt-4">Lanjut ke pembayaran</x-ui.button>
</x-ui.panel>
