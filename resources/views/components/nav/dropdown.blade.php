{{-- Dropdown navbar. Terbuka saat hover atau fokus (tanpa JS). <x-nav.dropdown label="Home" :href="..." wide> --}}
@props(['label', 'href' => '#', 'wide' => false, 'active' => false])
<div class="group relative flex items-center">
    <a href="{{ $href }}" @class([
        'relative inline-flex items-center gap-1.5 rounded-md px-3.5 py-2 font-display text-base font-medium transition duration-150 ease-out hover:scale-95 active:scale-90 motion-reduce:transition-none after:absolute after:inset-x-3.5 after:bottom-0 after:h-0.5 after:origin-center after:rounded-full after:bg-accent after:transition-transform after:duration-200 motion-reduce:after:transition-none',
        'text-fg after:scale-x-100' => $active,
        'text-muted after:scale-x-0 hover:text-fg group-hover:text-fg group-hover:after:scale-x-100 group-focus-within:after:scale-x-100' => ! $active,
    ])>{{ $label }} <x-ui.icon name="keyboard_arrow_down" class="size-4 transition-transform duration-200 motion-reduce:transition-none group-hover:rotate-180 group-focus-within:rotate-180" /></a>

    <div class="absolute left-0 top-full z-40 hidden pt-2 group-focus-within:block group-hover:block">
        <div @class([
            'menu-fill min-w-52 rounded-xl border border-line-accent bg-deep/95 p-2 shadow-elev backdrop-blur-lg',
            '[&>a]:block [&>a]:rounded-lg [&>a]:px-3 [&>a]:py-2 [&>a]:text-sm [&>a]:text-muted [&>a:hover]:text-fg [&>a:focus-visible]:text-fg',
            'grid min-w-80 grid-cols-2' => $wide,
        ])>
            {{ $slot }}
        </div>
    </div>
</div>
