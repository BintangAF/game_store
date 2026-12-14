{{-- Pilihan metode pembayaran (radio berbentuk kartu). <x-checkout.payment-option value="qris" label="QRIS" hint="..." :checked="true" /> --}}
@props(['value', 'label', 'hint' => null, 'checked' => false])
<label class="flex cursor-pointer items-center gap-3 rounded-sm border border-line bg-deep/60 p-3.5 transition hover:border-line-accent has-[:checked]:border-accent-2 has-[:checked]:bg-accent-2/10">
    <input type="radio" name="payment_method" value="{{ $value }}" @checked($checked) class="size-4 shrink-0 accent-accent-2">
    <span class="min-w-0">
        <span class="block text-sm font-bold">{{ $label }}</span>
        @if ($hint)
            <span class="block text-xs text-soft">{{ $hint }}</span>
        @endif
    </span>
</label>
