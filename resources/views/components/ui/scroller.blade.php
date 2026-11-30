{{--
  Baris yang bisa digeser: tombol kiri/kanan di desktop, swipe di HP, titik halaman di bawah.
  Isi slot = item. Desktop menampilkan 5 item sekaligus. JS: resources/js/modules/scroller.js
--}}
<div data-js="scroller" {{ $attributes->merge(['class' => 'relative']) }}>
    <div data-scroller-track class="flex snap-x snap-mandatory gap-3 overflow-x-auto scroll-smooth pb-1 [scrollbar-width:none] [&>*]:shrink-0 [&>*]:basis-40 [&>*]:snap-start md:[&>*]:basis-[calc((100%_-_3rem)/5)]">
        {{ $slot }}
    </div>
        <button type="button" data-scroller-prev aria-label="Geser ke kiri"
            class="absolute left-2 top-[calc(50%_-_0.5rem)] hidden size-10 -translate-y-1/2 place-items-center text-white md:grid">
        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-10 drop-shadow-[0_1px_4px_rgb(0_0_0/0.8)]" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 5-7 7 7 7"/></svg>
    </button>
    <button type="button" data-scroller-next aria-label="Geser ke kanan"
            class="absolute right-2 top-[calc(50%_-_0.5rem)] hidden size-10 -translate-y-1/2 place-items-center text-white md:grid">
        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-10 drop-shadow-[0_1px_4px_rgb(0_0_0/0.8)]" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 5 7 7-7 7"/></svg>
    </button>
</div>
