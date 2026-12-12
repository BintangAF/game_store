{{-- Baris toko: Telusuri, Rekomendasi, Kategori, pencarian, wishlist, masuk/daftar, keranjang. --}}
<div class="border-t border-line">
    <div class="relative mx-auto flex max-w-[1240px] items-center gap-4 px-5 py-2">
        <nav class="hidden items-center gap-1 md:flex">
            {{-- Panel lebar: isi pratinjau dari $navMenu (App\Support\NavMenu). --}}
            <x-nav.mega label="Browse" :href="route('search')">
                <div class="flex gap-8">
                    <nav class="menu-fill w-52 shrink-0 [&>a]:block [&>a]:rounded-lg [&>a]:px-3 [&>a]:py-2 [&>a]:text-sm [&>a]:text-muted [&>a:hover]:text-fg [&>a:focus-visible]:text-fg">
                        <p class="mb-2 px-3 text-xs font-extrabold uppercase tracking-[2px] text-soft">Browse</p>
                        <a href="{{ route('search') }}">All games</a>
                        <a href="{{ route('search', ['sort' => 'newest']) }}">New releases</a>
                        <a href="{{ route('search', ['sort' => 'bestseller']) }}">Best sellers</a>
                    </nav>
                    <x-nav.preview-games title="New releases" :games="$navMenu['newest'] ?? []" />
                </div>
            </x-nav.mega>
            <x-nav.mega label="Recommended" :href="route('home')">
                <div class="flex gap-8">
                    <nav class="menu-fill w-52 shrink-0 [&>a]:block [&>a]:rounded-lg [&>a]:px-3 [&>a]:py-2 [&>a]:text-sm [&>a]:text-muted [&>a:hover]:text-fg [&>a:focus-visible]:text-fg">
                        <p class="mb-2 px-3 text-xs font-extrabold uppercase tracking-[2px] text-soft">Recommended</p>
                        <a href="{{ route('home') }}">For you</a>
                        <a href="{{ route('search', ['sort' => 'popular']) }}">Popular</a>
                    </nav>
                    <x-nav.preview-games title="Trending now" :games="$navMenu['popular'] ?? []" />
                </div>
            </x-nav.mega>
            <x-nav.mega label="Categories" :href="route('search')">
                @if (! empty($navMenu['categories']))
                    <p class="mb-3 text-xs font-extrabold uppercase tracking-[2px] text-soft">Top categories</p>
                    @php
                        // Warna ubin bergantian: merah, oranye, kuning, hijau, tosca, biru, ungu, pink (token cat-1 ... cat-8 di theme.css)
                        $catTints = ['from-cat-1/60', 'from-cat-2/60', 'from-cat-3/60', 'from-cat-4/60', 'from-cat-5/60', 'from-cat-6/60', 'from-cat-7/60', 'from-cat-8/60'];
                    @endphp
                    <div class="mb-4 grid grid-cols-3 gap-3 lg:grid-cols-6">
                        @foreach ($navMenu['categories'] as $cat)
                            <a href="{{ route('search', ['category' => $cat->category_id]) }}" class="relative block aspect-video overflow-hidden rounded-lg transition duration-150 hover:scale-[0.97]">
                                @if ($cat->cover_image_path)
                                    <img src="{{ Storage::url($cat->cover_image_path) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover">
                                @else
                                    <x-ui.placeholder :hue="($cat->category_id * 47) % 360" class="absolute inset-0" />
                                @endif
                                <span class="absolute inset-0 bg-linear-to-br {{ $catTints[$loop->index % count($catTints)] }} to-deep/60"></span>
                                <span class="absolute inset-0 flex items-center justify-center p-2">
                                    <span class="max-w-full truncate rounded-sm bg-fg px-2.5 py-1 text-xs font-extrabold uppercase text-deep">{{ $cat->category_name }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if (! empty($navMenu['tags']))
                    <div class="mb-5 flex flex-wrap items-center gap-1.5">
                        @foreach ($navMenu['tags'] as $tag)
                            <x-ui.chip kind="tag" :id="$tag->tag_id">{{ $tag->tag_name }}</x-ui.chip>
                        @endforeach
                        <a href="{{ route('search') }}" class="ml-auto text-xs font-bold text-accent hover:underline">View all games &rsaquo;</a>
                    </div>
                @endif

                <p class="mb-2 text-xs font-extrabold uppercase tracking-[2px] text-soft">All categories</p>
                <div class="columns-2 gap-x-6 md:columns-4 lg:columns-6">
                    @foreach ($navCategories ?? [] as $category)
                        <a href="{{ route('search', ['category' => $category->category_id]) }}" class="block break-inside-avoid py-1 text-sm text-muted transition hover:text-fg">{{ $category->category_name }}</a>
                    @endforeach
                </div>
            </x-nav.mega>
        </nav>

        <div class="flex flex-1 items-center gap-2 md:justify-end">
            @include('partials.header.search-form')
            <div class="hidden items-center gap-2 md:flex">
                <x-nav.link :href="route('wishlist')" :active="request()->routeIs('wishlist')">Wishlist</x-nav.link>
                @include('partials.header.auth-links')
                @include('partials.header.cart-link')
            </div>
        </div>
    </div>
</div>
