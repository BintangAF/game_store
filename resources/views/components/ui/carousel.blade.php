{{--
  Carousel: loop tanpa ujung, geser otomatis, dan slide sebelum/sesudahnya terlihat sedikit di kiri dan kanan.
  Isi slot = slide (satu elemen per slide). Klik slide samping untuk pindah ke sana.
  JS: resources/js/modules/carousel.js. Atribut: autoplay = jeda geser dalam ms (0 untuk mematikan).
--}}
@props(['autoplay' => 5000])
<div data-js="carousel" data-autoplay="{{ $autoplay }}" {{ $attributes->merge(['class' => 'relative']) }}>
    {{-- Viewport selebar layar supaya slide samping terlihat di luar kolom konten. --}}
    <div data-carousel-viewport class="relative left-1/2 -my-6 w-screen -translate-x-1/2 overflow-hidden py-6">
        <div data-carousel-track class="flex gap-4 will-change-transform [&>*]:shrink-0 [&>*]:transition [&>*]:duration-500">
            {{ $slot }}
        </div>
    </div>

        {{-- Titik penanda di kanan atas, panah di tengah kiri/kanan, supaya tidak menimpa harga dan tombol beli di kanan bawah. --}}
    <div data-carousel-dots class="absolute bottom-2 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1"></div>
        <button type="button" data-carousel-prev aria-label="Sebelumnya"
            class="absolute left-3 top-1/2 z-20 hidden size-10 -translate-y-1/2 place-items-center text-white md:grid">
        <svg aria-hidden="true" viewBox="0 0 24 24"
            class="size-10 drop-shadow-[0_1px_4px_rgb(0_0_0/0.8)]"
            fill="none" stroke="currentColor" stroke-width="5"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="m15 5-7 7 7 7"/>
        </svg>
    </button>

    <button type="button" data-carousel-next aria-label="Berikutnya"
            class="absolute right-3 top-1/2 z-20 hidden size-10 -translate-y-1/2 place-items-center text-white md:grid">
        <svg aria-hidden="true" viewBox="0 0 24 24"
            class="size-10 drop-shadow-[0_1px_4px_rgb(0_0_0/0.8)]"
            fill="none" stroke="currentColor" stroke-width="5"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 5 7 7-7 7"/>
        </svg>
    </button>
</div>
