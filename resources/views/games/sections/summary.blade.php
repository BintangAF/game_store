{{--
  Kolom info kanan ala Steam. Data: $game (cover_image_path, game_desc, release_date, developer_name,
  publisher_name, reviews_avg_star, reviews_count, categories, tags).
  Harga dan tombol beli ada di sections/buy-box.
--}}
@php
    $summary = Str::limit(trim(strip_tags((string) ($game->game_desc ?? ''))), 280);
@endphp
<aside aria-label="Ringkasan {{ $game->game_title }}" class="rounded-md border border-line bg-panel p-5 shadow-elev backdrop-blur-md">
    <x-game.cover :game="$game" class="aspect-[460/215] w-full rounded-sm border border-line" />

    @if ($summary !== '')
        <p class="mt-4 break-words text-sm leading-relaxed text-muted">{{ $summary }}</p>
    @endif

    <dl class="mt-4 grid grid-cols-[6.5rem_minmax(0,1fr)] gap-x-3 gap-y-2.5 text-sm">
        <dt class="text-soft">Ulasan</dt>
        <dd>
            <a href="#ulasan" class="hover:underline">
                <x-game.verdict :average="$game->reviews_avg_star ?? null" :count="$game->reviews_count ?? 0" />
            </a>
        </dd>

        <dt class="text-soft">Rilis</dt>
        <dd>{{ \Illuminate\Support\Carbon::parse($game->release_date)->format('d/m/Y') }}</dd>

        <dt class="text-soft">Pengembang</dt>
        <dd class="break-words">{{ $game->developer_name ?: '-' }}</dd>

        <dt class="text-soft">Penerbit</dt>
        <dd class="break-words">{{ $game->publisher_name ?: '-' }}</dd>
    </dl>

    @if (($game->categories ?? collect())->isNotEmpty() || ($game->tags ?? collect())->isNotEmpty())
        <div class="mt-4">
            <p class="text-sm text-soft">Kategori dan tag:</p>
            <div class="mt-1.5 flex flex-wrap gap-1.5">
                @foreach (($game->categories ?? collect()) as $category)
                    <x-ui.chip kind="category" :id="$category->category_id">{{ $category->category_name }}</x-ui.chip>
                @endforeach
                @foreach (($game->tags ?? collect()) as $tag)
                    <x-ui.chip kind="tag" :id="$tag->tag_id">{{ $tag->tag_name }}</x-ui.chip>
                @endforeach
            </div>
        </div>
    @endif
</aside>
