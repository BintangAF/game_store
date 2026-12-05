{{-- Banner rekomendasi (carousel berjalan). Gaya toko game: gambar penuh, judul di kiri bawah,
     rating di kiri, harga + wishlist + tombol beli di kanan bawah. Data: $featured (5-6 game).
     JS: carousel, hero-video (kursor di slide aktif -> video pratinjau diputar, lapisan gelap memudar). --}}
<x-ui.carousel>
    @foreach ($featured as $game)
        <article data-hero-video class="group relative flex min-h-[340px] max-md:min-h-[clamp(190px,52vw,260px)] items-end overflow-hidden rounded-lg border border-line bg-deep shadow-elev md:min-h-[400px]">
            <x-game.cover :game="$game" class="absolute inset-0 h-full w-full" />

            {{-- Video pratinjau: tersembunyi, muncul memudar saat diputar (diatur hero-video.js) --}}
           @if ($game->banner_video_path)
                <video data-hero-video-el muted loop playsinline preload="none"
                    poster="{{ $game->cover_image_path ? \Illuminate\Support\Facades\Storage::url($game->cover_image_path) : '' }}"
                    class="pointer-events-none absolute inset-0 size-full object-cover opacity-0 transition-opacity duration-500 group-data-[playing]:opacity-100">
                    <source src="{{ \Illuminate\Support\Facades\Storage::url($game->banner_video_path) }}" type="video/mp4">
                </video>
            @endif

            {{-- Gelap hanya di bagian bawah supaya gambar tetap terlihat jelas di atas. Memudar saat video diputar. --}}
            <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-black/90 via-black/35 via-40% to-transparent to-70% transition-opacity duration-500 group-data-[playing]:opacity-0"></div>

            <div class="relative z-10 flex w-full flex-col gap-4 p-5 max-md:gap-2.5 max-md:p-4 [text-shadow:0_1px_3px_rgb(0_0_0/0.85),0_2px_14px_rgb(0_0_0/0.6)] md:p-7">
                <h3 class="text-2xl max-md:text-lg font-black leading-tight [text-shadow:0_2px_16px_rgb(0_0_0/0.6)] md:text-[2rem]">
                    <a href="{{ route('games.show', $game->game_id) }}" class="hover:text-buy">{{ $game->game_title }}</a>
                </h3>

                <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
                    {{-- Kiri: rating dan jumlah ulasan --}}
                    <x-game.rating :average="$game->reviews_avg_star ?? null" :count="$game->reviews_count ?? 0" class="!text-base max-md:!text-sm !text-fg" />

                    {{-- Kanan: harga, wishlist, tambah ke keranjang --}}
                    <div class="flex flex-wrap items-center gap-3">
                        <x-game.price :game="$game" class="max-md:[&_span]:text-sm" />

                        <form method="POST" action="{{ route('wishlist.store') }}">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                            <button type="submit" aria-label="Add to wishlist"
                                    class="grid size-11 max-md:size-9 place-items-center rounded-sm border border-line-accent bg-deep/60 text-lg backdrop-blur transition hover:border-accent hover:bg-accent"><x-ui.icon name="favorite" class="size-5" /></button>
                        </form>

                        @if (\App\Http\Controllers\CartController::unitPrice($game) <= 0)
                            <form method="POST" action="{{ route('games.claim') }}">
                                @csrf
                                <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                                <x-ui.button type="submit" variant="buy" size="lg" class="max-md:!px-4 max-md:!py-2 max-md:!text-sm">Claim</x-ui.button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('cart.store') }}">
                                @csrf
                                <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                                <x-ui.button type="submit" size="lg" class="max-md:!px-4 max-md:!py-2 max-md:!text-sm">Add to cart</x-ui.button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </article>
    @endforeach
</x-ui.carousel>