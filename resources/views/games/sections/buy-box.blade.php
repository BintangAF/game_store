{{-- Kotak beli. Data: $game, $owned, $inCart, $wishlisted. --}}
@php
    $rows = [
        'Pengembang' => $game->developer_name,
        'Penerbit' => $game->publisher_name,
        'Rilis' => \Illuminate\Support\Carbon::parse($game->release_date)->format('d/m/Y'),
        'Kategori' => ($game->categories ?? collect())->pluck('category_name')->join(', '),
    ];
    $isOwned = $owned ?? false;
    $downloadUrl = $game->game_file_path ? \Illuminate\Support\Facades\Storage::url($game->game_file_path) : null;
    $downloadClass = 'inline-flex w-full items-center justify-center gap-2 rounded-sm bg-buy px-4.5 py-2.5 text-sm font-bold text-deep transition hover:brightness-110';
@endphp
<x-ui.panel class="lg:sticky lg:top-36">
    <x-game.cover :game="$game" class="aspect-video w-full rounded-sm" />

    <dl class="mt-4 text-sm">
        @foreach ($rows as $label => $value)
            <div class="flex justify-between gap-4 border-b border-line py-2">
                <dt class="font-semibold text-soft">{{ $label }}</dt>
                <dd class="text-right">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Harga disembunyikan kalau game sudah dimiliki --}}
    @unless ($isOwned)
        <x-game.price :game="$game" class="mt-4 text-lg" />
    @endunless

    <div class="mt-4 space-y-2">
        @if ($isOwned)
            @if ($downloadUrl)
                <a href="{{ $downloadUrl }}" download class="{{ $downloadClass }}">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>
                    Download
                </a>
            @else
                <button type="button" disabled title="File game belum tersedia" class="{{ $downloadClass }} cursor-not-allowed opacity-60 hover:brightness-100">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>
                    Download
                </button>
            @endif
        @elseif ($inCart ?? false)
            <x-ui.button :href="route('cart')" variant="purple" block>Sudah di keranjang, lihat keranjang</x-ui.button>
        @else
            <form method="POST" action="{{ route('cart.store') }}">
                @csrf
                <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                <x-ui.button type="submit" block>Tambah ke keranjang</x-ui.button>
            </form>
        @endif

        {{-- Wishlist hanya untuk game yang belum dimiliki --}}
        @unless ($isOwned)
            @if ($wishlisted ?? false)
                <form method="POST" action="{{ route('wishlist.destroy', $game->game_id) }}">
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="ghost" block>Hapus dari wishlist</x-ui.button>
                </form>
            @else
                <form method="POST" action="{{ route('wishlist.store') }}">
                    @csrf
                    <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                    <x-ui.button type="submit" variant="ghost" block>Tambah ke wishlist</x-ui.button>
                </form>
            @endif
        @endunless
    </div>
</x-ui.panel>