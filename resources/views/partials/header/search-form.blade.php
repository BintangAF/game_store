<form action="{{ route('search') }}" method="GET" class="relative w-full md:max-w-95">
    <x-ui.icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4.5 -translate-y-1/2 text-soft" />
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search games, studios, publishers..." aria-label="Search games"
           class="w-full rounded-full border border-line bg-fg/6 py-2 pl-9 pr-4 text-sm text-fg outline-none transition placeholder:text-soft focus:border-accent-2 focus:bg-deep focus:ring-4 focus:ring-accent-2/20">
</form>
