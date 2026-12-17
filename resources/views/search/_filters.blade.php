@php
    $chipState = fn (string $name, $id) => in_array($id, $filters[$name] ?? []) ? 1 : (in_array($id, $filters[$name.'_not'] ?? []) ? 2 : 0);
    $chip = 'border border-transparent bg-fg/8 px-2.5 py-1 text-xs font-bold text-muted transition hover:bg-fg/16 hover:text-fg '
          .'data-[state=1]:border-accent-2 data-[state=1]:bg-accent-2 data-[state=1]:text-deep '
          .'data-[state=2]:border-accent/50 data-[state=2]:bg-accent/15 data-[state=2]:text-accent-soft data-[state=2]:line-through';
    $head = 'mb-2 flex items-center gap-3 text-sm font-bold text-fg after:h-px after:flex-1 after:bg-line';
    $activeCount = count($filters['category'] ?? []) + count($filters['category_not'] ?? [])
        + count($filters['tag'] ?? []) + count($filters['tag_not'] ?? [])
        + collect(['q', 'os', 'min_rating', 'max_price'])->filter(fn ($key) => filled($filters[$key] ?? null))->count();
@endphp
<form method="GET" action="{{ route('search') }}" data-js="tag-filter">
    <input id="filter-toggle" type="checkbox" class="peer sr-only lg:hidden">
    <label for="filter-toggle" class="relative inline-flex size-11 cursor-pointer items-center justify-center rounded-md bg-fg/20 text-fg shadow-elev transition hover:bg-fg/30 peer-focus-visible:outline-2 peer-focus-visible:outline-accent-2 lg:hidden">
        <x-ui.icon name="filter" class="size-6" /><span class="sr-only">Open filter</span>
        @if ($activeCount)
            <span class="absolute -right-1.5 -top-1.5 grid min-w-5 place-items-center rounded-full bg-accent-2 px-1 text-[0.7rem] font-bold leading-5 text-deep">{{ $activeCount }}</span>
        @endif
    </label>

    <label for="filter-toggle" class="fixed inset-0 z-40 hidden bg-deep/70 backdrop-blur-sm peer-checked:block lg:hidden" aria-hidden="true"></label>

    <x-ui.panel class="max-lg:fixed max-lg:inset-x-3 max-lg:bottom-3 max-lg:top-16 max-lg:z-50 max-lg:hidden max-lg:overflow-y-auto max-lg:overscroll-contain max-lg:bg-page max-lg:peer-checked:block">
        <div class="mb-3 flex items-center justify-between gap-3">
            <h2 class="text-lg font-black">Filter</h2>
            <label for="filter-toggle" class="cursor-pointer text-soft hover:text-fg lg:hidden"><x-ui.icon name="close" class="size-6" /><span class="sr-only">Close filter</span></label>
        </div>
        <x-form.input name="q" label="Keywords" :value="$filters['q'] ?? null" />

        <x-form.select name="sort" label="Sort by"
                       :options="['relevant' => 'Most relevant', 'popular' => 'Most popular', 'rating' => 'Highest rated', 'newest' => 'Newest', 'cheapest' => 'Lowest price', 'expensive' => 'Highest price']" :selected="$filters['sort'] ?? 'relevant'" />

        <div class="mb-3">
            <label for="tag-search" class="mb-1 block text-xs font-bold text-fg">Filter by category &amp; tag</label>
            <input id="tag-search" data-tag-search type="search" placeholder="Search categories/tags..."
                   class="w-full border border-line bg-deep px-3 py-2 text-sm text-fg outline-none placeholder:text-soft focus:border-accent-2">
            <p class="mt-1.5 text-[0.7rem] leading-snug text-soft">Click once to include, twice to exclude, three times to clear.</p>
        </div>

        <div class="mb-3 space-y-4 pr-1 lg:max-h-72 lg:overflow-y-auto">
            <div>
                <p class="{{ $head }}">Categories</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($categories as $category)
                        <button type="button" data-tag-chip data-name="category" data-value="{{ $category->slug }}" data-state="{{ $chipState('category', $category->slug) }}" class="{{ $chip }}">{{ $category->category_name }}</button>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="{{ $head }}">Tags</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($tags as $tag)
                        <button type="button" data-tag-chip data-name="tag" data-value="{{ $tag->slug }}" data-state="{{ $chipState('tag', $tag->slug) }}" class="{{ $chip }}">{{ $tag->tag_name }}</button>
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

        <div class="flex gap-2 max-lg:sticky max-lg:bottom-0 max-lg:-mx-5 max-lg:-mb-5 max-lg:mt-4 max-lg:border-t max-lg:border-line max-lg:bg-page max-lg:p-4">
            <x-ui.button type="submit" class="flex-1">Search</x-ui.button>
            <x-ui.button :href="route('search')" variant="ghost">Reset</x-ui.button>
        </div>
    </x-ui.panel>
</form>
