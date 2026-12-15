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
        setTimeout(remove, 450);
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
