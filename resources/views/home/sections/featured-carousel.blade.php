{{-- Banner rekomendasi (carousel berjalan). Gaya toko game: gambar penuh, judul di kiri bawah,
     rating di kiri, harga + wishlist + tombol beli di kanan bawah. Data: $featured (5-6 game). JS: carousel. --}}
<x-ui.carousel>
    @foreach ($featured as $game)
        <article class="relative flex min-h-[340px] items-end overflow-hidden rounded-lg border border-line bg-deep shadow-elev md:min-h-[400px]">
            <x-game.cover :game="$game" class="absolute inset-0 h-full w-full" />

            {{-- Gelap hanya di bagian bawah supaya gambar tetap terlihat jelas di atas --}}
            <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-black/90 via-black/35 via-40% to-transparent to-70%"></div>

            <div class="relative z-10 flex w-full flex-col gap-4 p-5 md:p-7">
                <h3 class="text-2xl font-black leading-tight [text-shadow:0_2px_16px_rgb(0_0_0/0.6)] md:text-[2rem]">
                    <a href="{{ route('games.show', $game->game_id) }}" class="hover:text-buy">{{ $game->game_title }}</a>
                </h3>

                <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                    {{-- Kiri: rating dan jumlah ulasan --}}
                    <x-game.rating :average="$game->reviews_avg_star ?? null" :count="$game->reviews_count ?? 0" class="!text-base !text-fg" />

                    {{-- Kanan: harga, wishlist, tambah ke keranjang --}}
                    <div class="flex flex-wrap items-center gap-3">
                        <x-game.price :game="$game" />

                        <form method="POST" action="{{ route('wishlist.store') }}">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                            <button type="submit" aria-label="Tambah ke wishlist"
                                    class="grid size-11 place-items-center rounded-sm border border-line-accent bg-deep/60 text-lg backdrop-blur transition hover:border-accent hover:bg-accent">&#9825;</button>
                        </form>

                        <form method="POST" action="{{ route('cart.store') }}">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                            <x-ui.button type="submit" size="lg">Tambah ke keranjang</x-ui.button>
                        </form>
                    </div>
                </div>
            </div>
        </article>
    @endforeach
</x-ui.carousel>