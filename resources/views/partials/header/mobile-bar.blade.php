{{--
  Header mobile ala Steam (hanya tampil di bawah md, tanpa logo):
  baris 1 = tombol menu samping + pencarian, baris 2 = "Menu" (panel buka-tutup) + Wishlist + Cart.
  Panel Menu memakai checkbox #mnav-toggle (tanpa JS); bagian di dalamnya memakai <details> (accordion).
  Header desktop ada di partials/header/top dan store-nav, tidak diubah.
--}}
<div class="border-b border-line bg-header-top/60 shadow-elev backdrop-blur-sm md:hidden">
    <div class="flex items-center gap-2.5 px-3 py-2">
        <label for="drawer-toggle" class="cursor-pointer text-fg" aria-label="Open menu"><x-ui.icon name="menu" class="size-7" /></label>
        <form action="{{ route('search') }}" method="GET" class="flex min-w-0 flex-1">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search the store" aria-label="Search games"
                   class="min-w-0 flex-1 rounded-none border border-line bg-fg/6 px-2.5 py-1.5 text-sm text-fg outline-none placeholder:text-soft focus:border-accent-2">
            <button type="submit" aria-label="Search" class="grid w-10 place-items-center bg-accent text-fg"><x-ui.icon name="search" class="size-4.5" /></button>
        </form>
    </div>

    <input id="mnav-toggle" type="checkbox" autocomplete="off" class="peer sr-only">
    <div class="flex items-center justify-between gap-2 px-3 pb-2 peer-checked:[&_.chev]:rotate-180">
        <label for="mnav-toggle" class="inline-flex cursor-pointer items-center gap-1 py-1 text-sm font-bold text-fg">
            <span class="nav-underline">Menu</span> <x-ui.icon name="keyboard_arrow_down" class="chev size-4 transition-transform" />
        </label>
        <div class="flex items-center gap-3">
            <a href="{{ route('wishlist') }}" class="inline-flex items-center gap-1 text-xs font-bold text-fg"><x-ui.icon name="star" class="size-4" /> <span class="nav-underline">Wishlist</span></a>
            <a href="{{ route('cart') }}" class="inline-flex items-center gap-1 bg-buy px-2.5 py-1 text-xs font-bold text-deep">
                <x-ui.icon-cart class="size-3.5" /> Cart
                <span class="text-xs font-extrabold">{{ $cartCount ?? 0 }}</span>
            </a>
        </div>
    </div>

    {{-- Panel Menu: isinya meniru menu Browse / Recommended / Categories di desktop --}}
    <div class="hidden max-h-[75vh] overflow-y-auto border-t border-line bg-header-nav/70 peer-checked:block">
        @php
            $navSummary = 'flex cursor-pointer list-none items-center justify-between px-3 py-2.5 text-sm font-bold [&::-webkit-details-marker]:hidden';
            $navLabel = 'px-3 pt-2 text-[0.65rem] font-extrabold uppercase tracking-[2px] text-soft';
            $navPlain = 'grid grid-cols-2 gap-x-3 px-3 pb-2 text-muted [&>a]:py-2 [&>a]:text-sm [&>a:hover]:text-fg';
        @endphp

        <details name="mnav" class="group border-b border-line">
            <summary class="{{ $navSummary }}"><span class="nav-underline">Browse</span> <x-ui.icon name="keyboard_arrow_down" class="size-4 transition-transform group-open:rotate-180" /></summary>
            <p class="{{ $navLabel }}">Browse top destinations</p>
            <div class="grid grid-cols-2 gap-2 px-3 py-2">
                @foreach ([['All games', route('search')], ['New releases', route('search', ['sort' => 'newest'])], ['Best sellers', route('search', ['sort' => 'bestseller'])], ['Popular', route('search', ['sort' => 'popular'])]] as [$text, $url])
                    <a href="{{ $url }}" class="grid place-items-center bg-accent-2/70 px-2 py-3 text-center text-xs font-black uppercase tracking-wide text-fg transition hover:bg-accent-2 active:scale-95">{{ $text }}</a>
                @endforeach
            </div>
            <div class="{{ $navPlain }}">
                <a href="{{ route('collection') }}">Collection</a>
                <a href="{{ route('wishlist') }}">My wishlist</a>
                <a href="{{ route('cart') }}">My cart</a>
                <a href="{{ route('about') }}">About</a>
            </div>
        </details>

        <details name="mnav" class="group border-b border-line">
            <summary class="{{ $navSummary }}"><span class="nav-underline">Recommended</span> <x-ui.icon name="keyboard_arrow_down" class="size-4 transition-transform group-open:rotate-180" /></summary>
            <p class="{{ $navLabel }}">Top sellers</p>
            <div class="space-y-1.5 px-3 py-2">
                @forelse (collect($navMenu['popular'] ?? [])->take(3) as $game)
                    <a href="{{ route('games.show', $game->game_id) }}" class="flex items-center gap-3 overflow-hidden bg-fg/8">
                        <x-game.cover :game="$game" class="aspect-video w-24 shrink-0" />
                        <div class="min-w-0 py-1 pr-3">
                            <p class="truncate text-xs font-extrabold">{{ $game->game_title }}</p>
                            <x-game.price :game="$game" class="[&_span]:text-xs" />
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-soft">No games yet.</p>
                @endforelse
            </div>
            <div class="{{ $navPlain }}">
                <a href="{{ route('home') }}">For you</a>
                <a href="{{ route('search', ['sort' => 'popular']) }}">Popular</a>
                <a href="{{ route('search', ['sort' => 'newest']) }}">New releases</a>
                <a href="{{ route('search', ['sort' => 'bestseller']) }}">Best sellers</a>
            </div>
        </details>

        <details name="mnav" class="group border-b border-line">
            <summary class="{{ $navSummary }}"><span class="nav-underline">Categories</span> <x-ui.icon name="keyboard_arrow_down" class="size-4 transition-transform group-open:rotate-180" /></summary>
            @if (! empty($navMenu['tags']))
                <div class="flex flex-wrap gap-1.5 px-3 pt-2">
                    @foreach ($navMenu['tags'] as $tag)
                        <x-ui.chip kind="tag" :id="$tag->tag_id">{{ $tag->tag_name }}</x-ui.chip>
                    @endforeach
                </div>
            @endif
            <p class="{{ $navLabel }}">All categories</p>
            <div class="grid grid-cols-2 gap-x-3 px-3 pb-2 [&>a]:py-2 [&>a]:text-sm [&>a]:text-muted [&>a:hover]:text-fg">
                @foreach ($navCategories ?? [] as $category)
                    <a href="{{ route('search', ['category' => $category->category_id]) }}">{{ $category->category_name }}</a>
                @endforeach
            </div>
        </details>
    </div>
</div>
