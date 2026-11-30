// Baris yang bisa digeser tanpa ujung (loop): tombol kiri/kanan, titik halaman, dan swipe (native).
// Cara kerja: isi baris digandakan jadi 3 set (klon | asli | klon). Posisi selalu dijaga di set tengah;
// saat geseran selesai dan posisi masuk set klon, posisi dipindah diam-diam ke set tengah yang kembar,
// jadi pengguna merasa terus maju tanpa pernah "mundur".
// HTML: <div data-js="scroller"> [data-scroller-track] [data-scroller-prev] [data-scroller-next] [data-scroller-dots]
const DOT_ON = ['w-6', 'bg-accent'];
const DOT_OFF = ['w-2', 'bg-fg/40'];

export default function scroller(el) {
    const track = el.querySelector('[data-scroller-track]');
    const prev = el.querySelector('[data-scroller-prev]');
    const next = el.querySelector('[data-scroller-next]');
    const dotsBox = el.querySelector('[data-scroller-dots]');
    if (!track) return;

    const originals = [...track.children];
    const n = originals.length;
    // Semua item muat dalam satu layar: tidak perlu loop.
    const loop = n > 1 && track.scrollWidth > track.clientWidth + 2;

    if (loop) {
        const cloneOf = (node) => {
            const copy = node.cloneNode(true);
            copy.setAttribute('aria-hidden', 'true');
            copy.querySelectorAll('a, button').forEach((x) => (x.tabIndex = -1));
            return copy;
        };
        track.prepend(...originals.map(cloneOf));
        track.append(...originals.map(cloneOf));
    }

    // Lebar satu set (item + jarak antar item) dan jumlah halaman asli.
    const setWidth = () => (loop ? track.children[n].offsetLeft - track.children[0].offsetLeft : 0);
    const gap = () => parseFloat(getComputedStyle(track).columnGap) || 0;
    const pages = () => {
        const real = loop ? setWidth() - gap() : track.scrollWidth;
        return Math.max(1, Math.ceil((real - 2) / track.clientWidth));
    };
    const base = () => (loop ? setWidth() : 0); // posisi awal set tengah

    // Pindah posisi seketika (tanpa animasi dan tanpa snap).
    const jumpTo = (left) => {
        track.style.scrollBehavior = 'auto';
        track.style.scrollSnapType = 'none';
        track.scrollLeft = left;
        requestAnimationFrame(() => {
            track.style.scrollBehavior = '';
            track.style.scrollSnapType = '';
        });
    };

    const page = () => {
        if (!loop) return Math.round(track.scrollLeft / track.clientWidth);
        const w = setWidth();
        const inSet = (((track.scrollLeft - w) % w) + w) % w;
        return Math.min(pages() - 1, Math.round(inSet / track.clientWidth));
    };

    let dots = [];
    const buildDots = () => {
        if (!dotsBox) return;
        dotsBox.replaceChildren();
        dots = Array.from({ length: pages() }, (_, k) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', `Halaman ${k + 1}`);
            dot.className = 'relative h-1 rounded-[1px] transition-all before:absolute before:-inset-y-2 before:inset-x-0 before:content-[\'\']';
            dot.addEventListener('click', () => {
                // Ke halaman k lewat jalur terdekat dari posisi sekarang.
                const target = base() + k * track.clientWidth;
                const w = setWidth();
                const candidates = loop ? [target - w, target, target + w] : [target];
                const best = candidates.reduce((a, b) => (Math.abs(b - track.scrollLeft) < Math.abs(a - track.scrollLeft) ? b : a));
                track.scrollTo({ left: best, behavior: 'smooth' });
            });
            dotsBox.append(dot);
            return dot;
        });
        dotsBox.classList.toggle('hidden', dots.length < 2);
    };

    const update = () => {
        const current = page();
        dots.forEach((d, k) => {
            d.classList.remove(...(k === current ? DOT_OFF : DOT_ON));
            d.classList.add(...(k === current ? DOT_ON : DOT_OFF));
        });
    };

    // Setelah geseran berhenti, kembalikan posisi ke set tengah kalau sudah masuk set klon.
    let idle;
    const recenter = () => {
        if (!loop) return;
        const w = setWidth();
        if (track.scrollLeft < w * 0.5) jumpTo(track.scrollLeft + w);
        else if (track.scrollLeft >= w * 1.5) jumpTo(track.scrollLeft - w);
    };

    // Panah selalu aktif: ada isi di kedua arah.
    prev?.addEventListener('click', () => track.scrollBy({ left: -track.clientWidth, behavior: 'smooth' }));
    next?.addEventListener('click', () => track.scrollBy({ left: track.clientWidth, behavior: 'smooth' }));

    let frame;
    track.addEventListener('scroll', () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(update);
        clearTimeout(idle);
        idle = setTimeout(recenter, 150);
    }, { passive: true });

    window.addEventListener('resize', () => {
        buildDots();
        if (loop) jumpTo(base() + (page() * track.clientWidth));
        update();
    });

    buildDots();
    if (loop) jumpTo(base());
    update();
}
