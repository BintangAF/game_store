// Tab: klik tombol [data-tab="nama"] untuk menampilkan panel [data-panel="nama"].
// HTML: <div data-js="tabs"> ... </div>
// Gaya sama dengan menu header (components/nav/link): teks polos + garis bawah pink untuk tab aktif.
const ON = ['text-fg', 'after:scale-x-100'];
const OFF = ['text-muted', 'after:scale-x-0', 'hover:text-fg', 'hover:after:scale-x-100'];

export default function tabs(el) {
    const buttons = el.querySelectorAll('[data-tab]');
    const panels = el.querySelectorAll('[data-panel]');

    const show = (name) => {
        buttons.forEach((b) => {
            const active = b.dataset.tab === name;
            b.setAttribute('aria-selected', active);
            b.classList.remove(...(active ? OFF : ON));
            b.classList.add(...(active ? ON : OFF));
        });
        panels.forEach((p) => p.classList.toggle('hidden', p.dataset.panel !== name));
    };

    buttons.forEach((b) => b.addEventListener('click', () => show(b.dataset.tab)));
    if (buttons[0]) show(buttons[0].dataset.tab);
}
