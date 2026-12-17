const DURATION = 500;
const GAP = 16;
const DOT_ON = ['w-7', 'bg-accent'];
const DOT_OFF = ['w-3.5', 'bg-fg/30'];
const CLONES = 2;
const SIDE = ['opacity-45', 'grayscale', 'scale-95', 'cursor-pointer'];

export default function carousel(el) {
    const viewport = el.querySelector('[data-carousel-viewport]');
    const track = el.querySelector('[data-carousel-track]');
    if (!viewport || !track) return;

    const originals = [...track.children];
    const total = originals.length;
    if (total < 2) return;

    const cloneOf = (node) => {
        const copy = node.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        if (copy.matches('a, button')) copy.tabIndex = -1;
        copy.querySelectorAll('a, button').forEach((x) => (x.tabIndex = -1));
        return copy;
    };
    for (let k = 1; k <= CLONES; k++) {
        track.prepend(cloneOf(originals[(total - k) % total]));
        track.append(cloneOf(originals[(k - 1) % total]));
    }
    const items = [...track.children];

    const dotsBox = el.querySelector('[data-carousel-dots]');
    const dots = originals.map((_, k) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', `Slide ${k + 1}`);
        dot.className = 'grid h-6 min-w-6 place-items-center';
        const bar = document.createElement('span');
        bar.className = 'block h-1 rounded-[1px] transition-all';
        dot.append(bar);
        dot.addEventListener('click', () => go(k + CLONES));
        dotsBox?.append(dot);
        return dot;
    });

    let index = CLONES;
    let locked = false;
    let timer = null;

    const layout = (animate) => {
        const width = el.clientWidth;
        items.forEach((s) => (s.style.width = `${width}px`));
        const x = (viewport.clientWidth - width) / 2 - index * (width + GAP);
        track.style.transition = animate ? `transform ${DURATION}ms ease` : 'none';
        track.style.transform = `translateX(${x}px)`;
    };

    const mark = () => {
        items.forEach((s, p) => SIDE.forEach((c) => s.classList.toggle(c, p !== index)));
        const real = (((index - CLONES) % total) + total) % total;
        dots.forEach((d, k) => {
            d.firstChild.classList.remove(...(k === real ? DOT_OFF : DOT_ON));
            d.firstChild.classList.add(...(k === real ? DOT_ON : DOT_OFF));
        });
    };

    const move = (i, animate = true) => {
        index = i;
        layout(animate);
        mark();
    };

    const go = (i) => {
        if (locked) return;
        locked = true;
        move(i);
        setTimeout(() => {
            if (index < CLONES || index > total + CLONES - 1) {
                items.forEach((s) => (s.style.transition = 'none'));
                move(index < CLONES ? index + total : index - total, false);
                void track.offsetWidth;
                items.forEach((s) => (s.style.transition = ''));
            }
            locked = false;
        }, DURATION + 20);
    };

    el.querySelector('[data-carousel-prev]')?.addEventListener('click', () => go(index - 1));
    el.querySelector('[data-carousel-next]')?.addEventListener('click', () => go(index + 1));

    track.addEventListener('click', (e) => {
        const p = items.findIndex((s) => s.contains(e.target));
        if (p === -1 || p === index) return;
        e.preventDefault();
        e.stopPropagation();
        go(p);
    }, true);

    const delay = Number(el.dataset.autoplay ?? 5000);
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const start = () => {
        if (!delay || reduced || timer) return;
        timer = setInterval(() => go(index + 1), delay);
    };
    const stop = () => {
        clearInterval(timer);
        timer = null;
    };

    el.addEventListener('mouseenter', stop);
    el.addEventListener('mouseleave', start);
    el.addEventListener('focusin', stop);
    el.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));

    let startX = null;
    track.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
        stop();
    }, { passive: true });
    track.addEventListener('touchend', (e) => {
        if (startX !== null) {
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) go(index + (dx < 0 ? 1 : -1));
        }
        startX = null;
        start();
    });

    window.addEventListener('resize', () => layout(false));

    move(CLONES, false);
    start();
}
