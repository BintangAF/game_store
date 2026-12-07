{{--
  Pemberitahuan berjalan di header. Label (POPULAR / SOON) DIAM di kiri; hanya teksnya yang bergerak menyamping.
  Tiap item: label (teks lencana), tone (accent | green | muted), text, href.
  Data: $headerNotices (dibagikan ke semua view, lihat app/Support/HeaderNotices.php).
  - Label yang diam menampilkan jenis teks yang sedang lewat di tepi kiri (JS mengganti label yang terlihat).
  - Dua grup berisi item yang sama (grup kedua = salinan, aria-hidden) supaya putarannya mulus tanpa jeda.
  - Jarak antar teks: class mx-8 pada penanda titik (bullet). Ubah di sini untuk jeda lebih pendek/panjang.
  JS: resources/js/modules/ticker.js. CSS: css/components/ticker.css. Kecepatan: data-speed (piksel per detik).
  Kosong = tidak ditampilkan.
--}}
@props(['items' => []])
@php
    $labels = collect($items)->unique('label')->values();
@endphp
@if (count($items))
    <div data-js="ticker" data-speed="45" role="region" aria-label="Notifications"
         {{ $attributes->merge(['class' => 'ticker flex h-9 items-center overflow-hidden rounded-full border border-line-accent bg-accent-2/10']) }}>
        {{-- Label diam. Semua jenis ditumpuk di satu sel supaya lebarnya tetap; yang aktif saja yang terlihat. --}}
        <div class="grid shrink-0 items-center pl-3 pr-3">
            @foreach ($labels as $notice)
                <x-ui.badge :tone="$notice['tone'] ?? 'green'" data-ticker-badge="{{ $notice['label'] ?? '' }}"
                            class="col-start-1 row-start-1 justify-self-start {{ $loop->first ? '' : 'invisible' }}">{{ $notice['label'] ?? '' }}</x-ui.badge>
            @endforeach
        </div>

        {{-- Area teks yang bergerak --}}
        <div class="ticker-viewport relative h-full min-w-0 flex-1 overflow-hidden">
            <div class="ticker-track flex h-full w-max items-center">
                @foreach ([false, true] as $isCopy)
                    <div data-ticker-group class="flex shrink-0 items-center" @if ($isCopy) aria-hidden="true" @endif>
                        @foreach ($items as $item)
                            <a href="{{ $item['href'] ?? '#' }}" data-ticker-item data-label="{{ $item['label'] ?? '' }}" @if ($isCopy) tabindex="-1" @endif
                               class="shrink-0 whitespace-nowrap text-sm transition hover:text-accent-2">{{ $item['text'] ?? '' }}</a>
                            <span class="mx-8 text-soft" aria-hidden="true">&bull;</span>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
