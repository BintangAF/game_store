<a href="{{ route('cart') }}" aria-label="Keranjang" class="inline-flex items-center gap-2 rounded-full bg-buy px-3.5 py-2 text-sm font-bold text-deep transition hover:brightness-110">
    <x-ui.icon-cart class="size-5" />
    Keranjang
    <span class="rounded-full bg-deep px-1.5 text-[0.68rem] font-extrabold text-fg">{{ $cartCount ?? 0 }}</span>
</a>