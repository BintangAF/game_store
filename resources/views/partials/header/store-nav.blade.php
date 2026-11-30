{{-- Baris toko: Telusuri, Rekomendasi, Kategori, pencarian, wishlist, masuk/daftar, keranjang. --}}
<div class="border-t border-line">
    <div class="relative mx-auto flex max-w-[1240px] items-center gap-4 px-5 py-2">
        <nav class="hidden items-center gap-1 md:flex">
            {{-- Panel lebar: isi pratinjau dari $navMenu (App\Support\NavMenu). --}}
            <x-nav.mega label="Telusuri" :href="route('search')">
                <div class="flex gap-8">
                    <nav class="w-52 shrink-0 [&>a]:block [&>a]:rounded-lg [&>a]:px-3 [&>a]:py-2 [&>a]:text-sm [&>a]:text-muted [&>a:hover]:bg-accent-2/15 [&>a:hover]:text-fg">
                        <p class="mb-2 px-3 text-xs font-extrabold uppercase tracking-[2px] text-soft">Telusuri</p>
                        <a href="{{ route('search') }}">Semua game</a>
                        <a href="{{ route('search', ['sort' => 'newest']) }}">Rilisan terbaru</a>
                        <a href="{{ route('search', ['sort' => 'bestseller']) }}">Terlaris</a>
                    </nav>
                    <x-nav.preview-games title="Rilisan terbaru" :games="$navMenu['newest'] ?? []" />
                </div>
            </x-nav.mega>
            <x-nav.mega label="Rekomendasi" :href="route('home')">
                <div class="flex gap-8">
                    <nav class="w-52 shrink-0 [&>a]:block [&>a]:rounded-lg [&>a]:px-3 [&>a]:py-2 [&>a]:text-sm [&>a]:text-muted [&>a:hover]:bg-accent-2/15 [&>a:hover]:text-fg">
                        <p class="mb-2 px-3 text-xs font-extrabold uppercase tracking-[2px] text-soft">Rekomendasi</p>
                        <a href="{{ route('home') }}">Untukmu</a>
                        <a href="{{ route('search', ['sort' => 'popular']) }}">Populer</a>
                    </nav>
                    <x-nav.preview-games title="Sedang populer" :games="$navMenu['popular'] ?? []" />
                </div>
            </x-nav.mega>
            <x-nav.mega label="Kategori" :href="route('search')">
                @if (! empty($navMenu['categories']))
                    <p class="mb-3 text-xs font-extrabold uppercase tracking-[2px] text-soft">Kategori teratas</p>
                    <div class="mb-4 grid grid-cols-3 gap-3 lg:grid-cols-6">
                        @foreach ($navMenu['categories'] as $cat)
                            <a href="{{ route('search', ['category' => $cat->category_id]) }}" class="relative block aspect-video overflow-hidden rounded-lg transition duration-150 hover:scale-[0.97]">
                                @if ($cat->cover_image_path)
                                    <img src="{{ Storage::url($cat->cover_image_path) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover">
                                @else
                                    <x-ui.placeholder :hue="($cat->category_id * 47) % 360" class="absolute inset-0" />
                                @endif
                                <span class="absolute inset-0 bg-linear-to-br from-accent-2/50 to-deep/60"></span>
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
                            <a href="{{ route('search', ['tag' => $tag->tag_id]) }}" class="rounded-sm border border-line bg-fg/7 px-2.5 py-1 text-xs font-bold text-muted transition hover:bg-accent-2/25 hover:text-fg">{{ $tag->tag_name }}</a>
                        @endforeach
                        <a href="{{ route('search') }}" class="ml-auto text-xs font-bold text-accent hover:underline">Lihat semua game &rsaquo;</a>
                    </div>
                @endif

                <p class="mb-2 text-xs font-extrabold uppercase tracking-[2px] text-soft">Semua kategori</p>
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
