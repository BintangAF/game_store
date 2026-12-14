{{-- Menu dengan panel lebar gaya Steam. Terbuka saat hover atau fokus (tanpa JS).
     Panel selebar wadah baris toko (wadah itu harus `relative`, lihat partials/header/store-nav).
     <x-nav.mega label="Kategori" :href="route('search')"> ...isi panel... </x-nav.mega> --}}
@props(['label', 'href' => '#', 'active' => false])
<div class="group flex items-center">
    <a href="{{ $href }}" @class([
        'relative inline-flex items-center gap-1.5 rounded-md px-3.5 py-2 font-display text-base font-medium transition duration-150 ease-out hover:scale-95 active:scale-90 motion-reduce:transition-none after:absolute after:inset-x-3.5 after:bottom-0 after:h-0.5 after:origin-center after:rounded-full after:bg-accent after:transition-transform after:duration-200 motion-reduce:after:transition-none',
        'text-fg after:scale-x-100' => $active,
        'text-muted after:scale-x-0 hover:text-fg group-hover:text-fg group-hover:after:scale-x-100 group-focus-within:after:scale-x-100' => ! $active,
    ])>{{ $label }} <x-ui.icon name="keyboard_arrow_down" class="size-4 transition-transform duration-200 motion-reduce:transition-none group-hover:rotate-180 group-focus-within:rotate-180" /></a>

    {{-- -mt-3 + pt-3: celah transparan yang menyambung ke menu, supaya panel tidak menutup saat kursor turun. --}}
    <div class="absolute inset-x-0 top-full z-40 -mt-3 hidden pt-3 group-focus-within:block group-hover:block">
        <div class="max-h-[75vh] overflow-y-auto rounded-xl border border-line-accent bg-deep/95 p-5 shadow-elev backdrop-blur-lg">
            {{ $slot }}
        </div>
    </div>
</div>
