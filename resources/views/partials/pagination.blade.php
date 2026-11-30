{{--
  Paginasi bertema. Dipakai: {{ $paginator->links('partials.pagination') }}
  Angka halaman polos tanpa kotak: redup, menyala + garis bawah pink saat kursor di atasnya.
  Halaman aktif: teks terang tebal + garis bawah pink permanen. Prev/Next berupa tombol kotak.
--}}
@php
    $num = 'relative px-3 py-2 text-sm font-medium transition duration-150 after:absolute after:inset-x-3 after:bottom-0.5 after:h-0.5 after:origin-center after:rounded-full after:bg-accent after:transition-transform after:duration-200 motion-reduce:transition-none motion-reduce:after:transition-none';
    $step = 'rounded-none border px-4 py-2 text-sm font-bold transition';
@endphp
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginasi" class="mt-6 flex flex-wrap items-center justify-center gap-1">
        @if ($paginator->onFirstPage())
            <span class="{{ $step }} mr-2 border-line text-soft opacity-50" aria-disabled="true">Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $step }} mr-2 border-line bg-panel hover:border-line-accent hover:bg-fg/10" aria-label="Halaman sebelumnya">Prev</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-soft">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="{{ $num }} font-black text-fg after:scale-x-100">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="{{ $num }} text-muted after:scale-x-0 hover:text-fg hover:after:scale-x-100">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $step }} ml-2 border-line bg-panel hover:border-line-accent hover:bg-fg/10" aria-label="Halaman berikutnya">Next</a>
        @else
            <span class="{{ $step }} ml-2 border-line text-soft opacity-50" aria-disabled="true">Next</span>
        @endif
    </nav>
@endif
