// Banner rekomendasi: kursor di slide aktif -> video pratinjau diputar dan lapisan gelap memudar.
// Memakai delegasi event supaya slide klon milik carousel (loop) ikut berfungsi.
export default function heroVideo() {
    const canHover = window.matchMedia('(hover: hover) and (min-width: 768px)');
    let current = null;

    const start = (slide) => {
        const video = slide.querySelector('video[data-hero-video-el]');
        if (!video) return;
        current = slide;
        video.play()
            .then(() => { if (current === slide) slide.setAttribute('data-playing', ''); })
            .catch(() => {});
    };

    const stop = (slide) => {
        slide.removeAttribute('data-playing');
        const video = slide.querySelector('video[data-hero-video-el]');
        if (video) { video.pause(); video.currentTime = 0; }
        if (current === slide) current = null;
    };

    document.addEventListener('mouseover', (e) => {
        if (!canHover.matches) return;
        const slide = e.target.closest('[data-hero-video]');
        if (!slide || slide === current) return;
        if (slide.classList.contains('cursor-pointer')) return; // slide samping (redup): abaikan
        start(slide);
    });

    document.addEventListener('mouseout', (e) => {
        const slide = e.target.closest('[data-hero-video]');
        if (!slide || slide.contains(e.relatedTarget)) return;
        stop(slide);
    });
}