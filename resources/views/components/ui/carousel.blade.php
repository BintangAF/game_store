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
    <div data-carousel-dots class="absolute right-5 top-5 z-20 flex items-center gap-1.5"></div>
    <button type="button" data-carousel-prev aria-label="Sebelumnya"
            class="absolute left-3 top-1/2 z-20 hidden size-10 -translate-y-1/2 place-items-center rounded-full border border-line-accent bg-deep/80 text-xl backdrop-blur transition hover:bg-accent-2/20 md:grid">&lsaquo;</button>
    <button type="button" data-carousel-next aria-label="Berikutnya"
            class="absolute right-3 top-1/2 z-20 hidden size-10 -translate-y-1/2 place-items-center rounded-full border border-line-accent bg-deep/80 text-xl backdrop-blur transition hover:bg-accent-2/20 md:grid">&rsaquo;</button>
</div>
