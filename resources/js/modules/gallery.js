// Galeri ala Steam: layar utama + deretan thumbnail yang bisa digeser.
// HTML: <div data-js="gallery"> dengan slide [data-gallery-slide="i"], thumbnail [data-gallery-thumb="i"],
// deretan [data-gallery-strip], dan tombol geser [data-gallery-prev] / [data-gallery-next].
export default function gallery(el) {
    const thumbs = el.querySelectorAll('[data-gallery-thumb]');
    const slides = el.querySelectorAll('[data-gallery-slide]');
    const strip = el.querySelector('[data-gallery-strip]');
    const prev = el.querySelector('[data-gallery-prev]');
    const next = el.querySelector('[data-gallery-next]');

    const show = (i) => {
        slides.forEach((s) => {
            const active = s.dataset.gallerySlide === i;
            s.classList.toggle('hidden', !active);
            // Video yang ditinggalkan dihentikan supaya suaranya tidak jalan di belakang.
            if (!active) s.querySelectorAll('video').forEach((v) => v.pause());
        });
        thumbs.forEach((t) => {
            const active = t.dataset.galleryThumb === i;
            t.setAttribute('aria-pressed', String(active));
            t.classList.toggle('border-accent', active);
            t.classList.toggle('opacity-100', active);
            t.classList.toggle('border-transparent', !active);
            t.classList.toggle('opacity-70', !active);
        });
    };

    thumbs.forEach((t) => t.addEventListener('click', () => show(t.dataset.galleryThumb)));
    if (thumbs[0]) show(thumbs[0].dataset.galleryThumb);

    if (strip && prev && next) {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        // Tombol hanya muncul bila thumbnail tidak muat; ujung deretan mengunci tombolnya.
        const sync = () => {
            const overflow = strip.scrollWidth > strip.clientWidth + 1;
            prev.hidden = !overflow;
            next.hidden = !overflow;
            prev.disabled = strip.scrollLeft <= 0;
            next.disabled = strip.scrollLeft + strip.clientWidth >= strip.scrollWidth - 1;
        };

        const go = (dir) => strip.scrollBy({
            left: dir * strip.clientWidth * 0.8,
            behavior: reduceMotion.matches ? 'auto' : 'smooth',
        });

        prev.addEventListener('click', () => go(-1));
        next.addEventListener('click', () => go(1));
        strip.addEventListener('scroll', sync, { passive: true });
        window.addEventListener('resize', sync);
        sync();
    }
}
