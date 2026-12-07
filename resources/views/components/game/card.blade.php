{{--
  Kartu gaya Steam: cover, judul, tag/kategori di dalam kartu, tombol harga di BAWAH kartu (terpisah).
  Tombol harga = link ke detail game.
  :wish="false" menyembunyikan tombol hati. :owned="true" (halaman Koleksi) mengubah tombol harga jadi "Download".
--}}
@props(['game', 'wish' => true, 'owned' => false])
<div data-game-tip class="group flex h-full flex-col transition duration-300 hover:-translate-y-1.5">
    <article class="flex flex-1 flex-col overflow-hidden rounded-none border border-line bg-panel shadow-elev backdrop-blur-md transition duration-300 group-hover:border-line-accent">
        <div class="relative aspect-video overflow-hidden">
            <a href="{{ route('games.show', $game->game_id) }}" class="block h-full" aria-label="{{ $game->game_title }}">
                <x-game.cover :game="$game" class="h-full w-full transition duration-500 group-hover:scale-105 max-md:text-[0px]" />
            </a>
            <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-deep/70 to-transparent to-45%"></div>
            @if (($game->reviews_count ?? 0) > 0)
                <span class="absolute left-2.5 top-2.5 rounded-full border border-line-accent bg-deep/80 px-2.5 py-0.5 text-xs max-md:left-1.5 max-md:top-1.5 max-md:px-1.5 max-md:text-[0.65rem] font-extrabold text-star backdrop-blur">&#9733; {{ number_format($game->reviews_avg_star, 1, '.', ',') }}</span>
            @endif
            @if ($wish)
                <form method="POST" action="{{ route('wishlist.store') }}" class="absolute right-2.5 top-2.5 max-md:right-1.5 max-md:top-1.5">
                    @csrf
                    <input type="hidden" name="game_id" value="{{ $game->game_id }}">
                    <button type="submit" aria-label="Add to wishlist"
                            class="grid size-8 max-md:size-7 place-items-center rounded-full border border-line bg-deep/40 text-sm backdrop-blur transition hover:scale-110 hover:border-accent hover:bg-accent">&#9825;</button>
                </form>
            @endif
        </div>

        @php
            // Di halaman pencarian: kategori/tag yang sedang dipilih di filter ditampilkan lebih dulu
            $pickedCategories = array_map('intval', \Illuminate\Support\Arr::wrap(request('category')));
            $pickedTags = array_map('intval', \Illuminate\Support\Arr::wrap(request('tag')));
            // Selalu usahakan 4 chip: 2 kategori + 2 tag, dan kalau salah satunya kurang, digenapi dari yang lain.
            $allCategories = ($game->categories ?? collect())->sortByDesc(fn ($c) => in_array($c->category_id, $pickedCategories))->values();
            $allTags = ($game->tags ?? collect())->sortByDesc(fn ($t) => in_array($t->tag_id, $pickedTags))->values();
            $maxChips = 4;
            $nCategories = min($allCategories->count(), 2);
            $nTags = min($allTags->count(), $maxChips - $nCategories);
            $nCategories = min($allCategories->count(), $maxChips - $nTags);
            $chips = $allCategories->take($nCategories)
                ->map(fn ($c) => ['kind' => 'category', 'id' => $c->category_id, 'name' => $c->category_name])
                ->concat($allTags->take($nTags)->map(fn ($t) => ['kind' => 'tag', 'id' => $t->tag_id, 'name' => $t->tag_name]));
        @endphp
        <div class="flex flex-1 flex-wrap content-start gap-1.5 p-3 max-md:gap-1 max-md:p-2">
            <h3 class="min-h-10 w-full line-clamp-2 font-display text-base font-black leading-tight text-fg max-md:min-h-0 max-md:line-clamp-1 max-md:text-sm">
                <a href="{{ route('games.show', $game->game_id) }}" class="text-fg hover:text-accent-2">{{ $game->game_title }}</a>
            </h3>
            {{-- Di mobile hanya chip pertama yang tampil supaya semua kartu sama tinggi --}}
            @foreach ($chips as $chip)
                <x-ui.chip :kind="$chip['kind']" :id="$chip['id']" :class="$loop->first ? '' : 'max-md:hidden'">{{ $chip['name'] }}</x-ui.chip>
            @endforeach
        </div>
    </article>

    {{-- Tombol harga di bawah kartu --}}
    <a href="{{ route('games.show', $game->game_id) }}"
       class="mt-1.5 flex items-center justify-end self-end rounded-sm px-2 py-1 transition {{ $owned ? 'bg-buy text-deep hover:brightness-110' : 'bg-header-top hover:bg-header-top hover:ring-1 hover:ring-line-accent' }}">
        @if ($owned)
            <span class="inline-flex items-center gap-1.5 text-sm font-bold">
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>
                Download
            </span>
        @else
            <x-game.price :game="$game" class="justify-end max-md:[&_span]:text-sm" />
        @endif
    </a>
    <x-game.tooltip :game="$game" />
</div>