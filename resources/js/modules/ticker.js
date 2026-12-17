export default function ticker(el) {
    const groups = el.querySelectorAll('[data-ticker-group]');
    if (groups.length < 2) return;

    const viewport = el.querySelector('.ticker-viewport');
    const badges = [...el.querySelectorAll('[data-ticker-badge]')];
    const [first, second] = groups;
    const speed = Number(el.dataset.speed ?? 45);
    const originals = [...first.children].map((node) => node.cloneNode(true));

    const copyOf = (node) => {
        const copy = node.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        if (copy.matches('a, button')) copy.tabIndex = -1;
        copy.tabIndex = -1;
        return copy;
    };

    const showBadge = (label) => {
        badges.forEach((b) => b.classList.toggle('invisible', b.dataset.tickerBadge !== label));
    };

    const inStrip = new Set();
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((e) => (e.isIntersecting ? inStrip.add(e.target) : inStrip.delete(e.target)));
            if (!inStrip.size) return;
            const newest = [...inStrip].reduce((a, b) => (a.getBoundingClientRect().left > b.getBoundingClientRect().left ? a : b));
            showBadge(newest.dataset.label);
        },
        { root: viewport, rootMargin: '0px -88% 0px 0px' },
    );

    const build = () => {
        observer.disconnect();
        inStrip.clear();

        first.replaceChildren(...originals.map((node) => node.cloneNode(true)));

        let guard = 0;
        while (first.offsetWidth < window.innerWidth && guard++ < 12) {
            originals.forEach((node) => first.appendChild(copyOf(node)));
        }

        second.replaceChildren(...[...first.children].map(copyOf));
        el.style.setProperty('--ticker-duration', `${first.offsetWidth / speed}s`);

        el.querySelectorAll('[data-ticker-item]').forEach((item) => observer.observe(item));
    };

    build();
    document.fonts?.ready.then(build);
}
