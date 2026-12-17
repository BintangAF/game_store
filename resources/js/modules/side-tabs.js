const ON = ['bg-fg/8', 'font-bold', 'text-fg'];
const OFF = ['text-muted'];

export default function sideTabs(el) {
    const links = el.querySelectorAll('[data-side-tab]');
    const panels = el.querySelectorAll('[data-side-panel]');
    const names = [...links].map((l) => l.dataset.sideTab);

    const show = (name) => {
        links.forEach((l) => {
            const active = l.dataset.sideTab === name;
            l.classList.remove(...(active ? OFF : ON));
            l.classList.add(...(active ? ON : OFF));
            l.setAttribute('aria-current', active ? 'true' : 'false');
            if (active) l.scrollIntoView({ block: 'nearest', inline: 'center' });
        });
        panels.forEach((p) => p.classList.toggle('hidden', p.dataset.sidePanel !== name));
    };

    links.forEach((l) =>
        l.addEventListener('click', (e) => {
            e.preventDefault();
            show(l.dataset.sideTab);
            history.replaceState(null, '', '#' + l.dataset.sideTab);
        }),
    );

    const fromHash = location.hash.slice(1);
    show(names.includes(fromHash) ? fromHash : el.dataset.initial || names[0]);
}
