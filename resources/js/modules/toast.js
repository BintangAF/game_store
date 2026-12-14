// Notifikasi pop-up: hilang sendiri setelah beberapa detik, berhenti menghitung saat kursor di atasnya.
// Klik di mana saja pada notifikasi (atau tombol [data-toast-close] bila ada) untuk menutup.
// HTML: <div data-js="toast" data-duration="4000"> ... </div>
export default function toast(el) {
    let remaining = Number(el.dataset.duration) || 4000;
    let startedAt = 0;
    let timer = null;
    let closing = false;

    const close = () => {
        if (closing) return;
        closing = true;
        clearTimeout(timer);
        el.dataset.leaving = 'true';
        const remove = () => el.remove();
        el.addEventListener('animationend', remove, { once: true });
        setTimeout(remove, 450); // cadangan bila animasi dimatikan (pengguna memilih gerakan dikurangi)
    };

    const start = () => {
        startedAt = Date.now();
        timer = setTimeout(close, Math.max(remaining, 0));
    };

    const pause = () => {
        clearTimeout(timer);
        remaining -= Date.now() - startedAt;
    };

    el.addEventListener('mouseenter', pause);
    el.addEventListener('mouseleave', () => { if (!closing) start(); });
    el.addEventListener('click', close);

    start();
}
