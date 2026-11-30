{{-- Deskripsi. Data: $game->game_desc. Kategori dan tag tampil di kolom info (sections/summary). --}}
<x-ui.panel>
    <h2 class="mb-3 border-b border-line pb-2 text-lg font-black">Tentang game ini</h2>
    @if (filled($game->game_desc ?? null))
        <p class="whitespace-pre-line break-words text-sm leading-relaxed text-muted">{{ $game->game_desc }}</p>
    @else
        <p class="text-sm text-soft">Belum ada deskripsi untuk game ini.</p>
    @endif
</x-ui.panel>
