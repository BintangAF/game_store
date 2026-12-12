// Pemberitahuan berjalan di header: label di kiri DIAM, teks di kanan bergerak menyamping (marquee).
// Gerakannya dibuat CSS (css/components/ticker.css). Modul ini:
//   1) mengulang item sampai satu grup lebih lebar dari layar, supaya putarannya tidak menyisakan ruang kosong
//   2) mengatur durasi putaran dari kecepatan (data-speed = piksel per detik)
//   3) mengganti label yang terlihat di kiri (POPULAR / SOON) sesuai teks yang sedang masuk di tepi kiri
// HTML: lihat views/components/ui/ticker.blade.php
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
        copy.tabIndex = -1;
        return copy;
    };

    const showBadge = (label) => {
        badges.forEach((b) => b.classList.toggle('invisible', b.dataset.tickerBadge !== label));
    };

    // Teks yang baru masuk di jalur sempit tepi kiri menentukan label yang tampil.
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
    document.fonts?.ready.then(build); // ukur ulang setelah font termuat, lebar teks bisa berubah
}
