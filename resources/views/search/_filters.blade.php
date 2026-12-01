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
        <x-form.input name="q" label="Keywords" :value="$filters['q'] ?? null" />

        <x-form.select name="sort" label="Sort by"
                       :options="['relevant' => 'Most relevant', 'popular' => 'Most popular', 'rating' => 'Highest rated', 'newest' => 'Newest', 'cheapest' => 'Lowest price', 'expensive' => 'Highest price']" :selected="$filters['sort'] ?? 'relevant'" />

        {{-- Kategori & tag --}}
        <div class="mb-3">
            <label for="tag-search" class="mb-1 block text-xs font-bold text-accent-2">Filter by category &amp; tag</label>
            <input id="tag-search" data-tag-search type="search" placeholder="Search categories/tags..."
                   class="w-full border border-line bg-deep px-3 py-2 text-sm text-fg outline-none placeholder:text-soft focus:border-accent-2">
            <p class="mt-1.5 text-[0.7rem] leading-snug text-soft">Click once to include, twice to exclude, three times to clear.</p>
        </div>

        <div class="mb-3 max-h-72 space-y-4 overflow-y-auto pr-1">
            <div>
                <p class="{{ $head }}">Categories</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($categories as $category)
                        <button type="button" data-tag-chip data-name="category" data-value="{{ $category->category_id }}" data-state="{{ $chipState('category', $category->category_id) }}" class="{{ $chip }}">{{ $category->category_name }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="{{ $head }}">Tags</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($tags as $tag)
                        <button type="button" data-tag-chip data-name="tag" data-value="{{ $tag->tag_id }}" data-state="{{ $chipState('tag', $tag->tag_id) }}" class="{{ $chip }}">{{ $tag->tag_name }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <x-form.select name="match" label="Match included" :options="['any' => 'Any', 'all' => 'All']" :selected="$filters['match'] ?? 'any'" />

        <x-form.select name="os" label="Operating system" placeholder="All"
                       :options="$operatingSystems->pluck('os_name', 'os_id')->all()" :selected="$filters['os'] ?? null" />
        <x-form.select name="min_rating" label="Minimum rating" placeholder="All ratings"
                       :options="['4.5' => '4.5 and up', '4' => '4 and up', '3.5' => '3.5 and up', '3' => '3 and up']" :selected="$filters['min_rating'] ?? null" />
        <x-form.input name="max_price" label="Maximum price (Rp)" type="number" :value="$filters['max_price'] ?? null" />

        <div class="flex gap-2">
            <x-ui.button type="submit" class="flex-1">Search</x-ui.button>
            <x-ui.button :href="route('search')" variant="ghost">Reset</x-ui.button>
        </div>
    </x-ui.panel>
</form>
