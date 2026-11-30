{{-- Filter pencarian (gaya "Advanced Search"). Data: $categories, $tags, $operatingSystems, $filters.
     Chip kategori/tag: klik 1x = sertakan, 2x = kecualikan, 3x = hapus (JS: resources/js/modules/tag-filter.js). --}}
@php
    // state chip: 0 netral, 1 sertakan, 2 kecualikan (dibaca dari filter di URL)
    $chipState = fn (string $name, $id) => in_array($id, $filters[$name] ?? []) ? 1 : (in_array($id, $filters[$name.'_not'] ?? []) ? 2 : 0);
    $chip = 'border border-transparent bg-fg/8 px-2.5 py-1 text-xs font-bold text-muted transition hover:bg-fg/16 hover:text-fg '
          .'data-[state=1]:border-accent-2 data-[state=1]:bg-accent-2 data-[state=1]:text-deep '
          .'data-[state=2]:border-accent/50 data-[state=2]:bg-accent/15 data-[state=2]:text-accent-soft data-[state=2]:line-through';
    $head = 'mb-2 flex items-center gap-3 text-sm font-bold text-fg after:h-px after:flex-1 after:bg-line';
@endphp
<form method="GET" action="{{ route('search') }}" data-js="tag-filter">
    <x-ui.panel>
        <h2 class="mb-3 text-lg font-black">Filter</h2>
        <x-form.input name="q" label="Kata kunci" :value="$filters['q'] ?? null" />

        <x-form.select name="sort" label="Urutkan"
                       :options="['relevant' => 'Paling relevan', 'popular' => 'Terpopuler', 'rating' => 'Rating tertinggi', 'newest' => 'Terbaru', 'cheapest' => 'Harga terendah', 'expensive' => 'Harga tertinggi']" :selected="$filters['sort'] ?? 'relevant'" />

        {{-- Kategori & tag --}}
        <div class="mb-3">
            <label for="tag-search" class="mb-1 block text-xs font-bold text-accent-2">Filter kategori &amp; tag</label>
            <input id="tag-search" data-tag-search type="search" placeholder="Cari kategori/tag..."
                   class="w-full border border-line bg-deep px-3 py-2 text-sm text-fg outline-none placeholder:text-soft focus:border-accent-2">
            <p class="mt-1.5 text-[0.7rem] leading-snug text-soft">Klik sekali untuk menyertakan, dua kali untuk mengecualikan, tiga kali untuk menghapus.</p>
        </div>

        <div class="mb-3 max-h-72 space-y-4 overflow-y-auto pr-1">
            <div>
                <p class="{{ $head }}">Kategori</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($categories as $category)
                        <button type="button" data-tag-chip data-name="category" data-value="{{ $category->category_id }}" data-state="{{ $chipState('category', $category->category_id) }}" class="{{ $chip }}">{{ $category->category_name }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="{{ $head }}">Tag</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($tags as $tag)
                        <button type="button" data-tag-chip data-name="tag" data-value="{{ $tag->tag_id }}" data-state="{{ $chipState('tag', $tag->tag_id) }}" class="{{ $chip }}">{{ $tag->tag_name }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <x-form.select name="match" label="Cocokkan yang disertakan" :options="['any' => 'Salah satu', 'all' => 'Semua']" :selected="$filters['match'] ?? 'any'" />

        <x-form.select name="os" label="Sistem operasi" placeholder="Semua"
                       :options="$operatingSystems->pluck('os_name', 'os_id')->all()" :selected="$filters['os'] ?? null" />
        <x-form.select name="min_rating" label="Rating minimal" placeholder="Semua rating"
                       :options="['4.5' => '4,5 ke atas', '4' => '4 ke atas', '3.5' => '3,5 ke atas', '3' => '3 ke atas']" :selected="$filters['min_rating'] ?? null" />
        <x-form.input name="max_price" label="Harga maksimum (Rp)" type="number" :value="$filters['max_price'] ?? null" />

        <div class="flex gap-2">
            <x-ui.button type="submit" class="flex-1">Cari</x-ui.button>
            <x-ui.button :href="route('search')" variant="ghost">Reset</x-ui.button>
        </div>
    </x-ui.panel>
</form>
