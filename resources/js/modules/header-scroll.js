export default function headerScroll(header) {
    const topHeader = header.querySelector('[data-header-top]');
    const storeNav = header.querySelector('[data-header-store]');

    if (!topHeader || !storeNav) return;

    let lastScrollY = window.scrollY;
    let ticking = false;

    // Jeda (posisi scroll dalam px) -- ubah angka ini untuk mengatur kapan header bergerak.
    const HIDE_TOP_AT = 150;   // scroll turun: header atas hilang duluan di posisi ini
    const HIDE_NAV_AT = 400;   // scroll turun: setelah itu navigasi toko ikut hilang
    const SHOW_TOP_AT = 10;    // scroll naik: header atas baru muncul saat mentok di atas

    const TRANSITION = 'max-height 0.35s ease, opacity 0.25s ease, transform 0.35s ease';

    // Saat diam, tinggi dibiarkan alami (max-height: none) supaya ganti font atau resize
    // tidak membuat teks terpotong. Tinggi px hanya dipakai selama animasi.
    function rest(element) {
        element.style.overflow = 'visible';
        element.style.maxHeight = 'none';
        element.style.opacity = '1';
        element.style.transform = 'translateY(0)';
    }

    watchTransition(topHeader);
    watchTransition(storeNav);

    function watchTransition(element) {
        element.addEventListener('transitionend', (e) => {
            if (e.propertyName !== 'max-height') return;
            if (element.style.maxHeight !== '0px') rest(element);
        });
    }

    function hide(element, instant = false) {
        if (instant) {
            element.style.transition = 'none';
        } else {
            // Mulai dari tinggi sebenarnya supaya max-height bisa dianimasikan ke 0.
            element.style.maxHeight = `${element.scrollHeight}px`;
            void element.offsetHeight;
        }
        element.style.overflow = 'hidden';
        element.style.maxHeight = '0px';
        element.style.opacity = '0';
        element.style.transform = 'translateY(-12px)';
    }

    function show(element) {
        if (element.style.maxHeight === '0px') element.style.overflow = 'hidden';
        element.style.maxHeight = `${element.scrollHeight}px`;
        element.style.opacity = '1';
        element.style.transform = 'translateY(0)';
    }

    let topHidden = false;
    let navHidden = false;

    // Keadaan awal. Bila halaman dibuka dengan posisi scroll tersimpan (tombol back, refresh),
    // header langsung dalam keadaan yang benar, tanpa animasi.
    rest(topHeader);
    rest(storeNav);

    const startY = window.scrollY;
    if (startY > HIDE_TOP_AT) {
        topHidden = true;
        hide(topHeader, true);
    }
    if (startY >= HIDE_NAV_AT) {
        navHidden = true;
        hide(storeNav, true);
    }

    // Animasi baru dinyalakan setelah frame pertama, jadi tidak ada gerakan saat halaman dimuat.
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            topHeader.style.transition = TRANSITION;
            storeNav.style.transition = TRANSITION;
        });
    });

    function handleScroll() {
        const currentY = window.scrollY;
        const scrollingDown = currentY > lastScrollY + 5;
        const scrollingUp = currentY < lastScrollY - 5;

        // Mentok di atas: semuanya ditampilkan
        if (currentY <= SHOW_TOP_AT) {
            if (topHidden) {
                topHidden = false;
                show(topHeader);
            }
            if (navHidden) {
                navHidden = false;
                show(storeNav);
            }
        }

        // Scroll ke bawah
        else if (scrollingDown) {
            // Tahap 1: sembunyikan header atas
            if (currentY > HIDE_TOP_AT && !topHidden) {
                topHidden = true;
                hide(topHeader);
            }

            // Tahap 2: scroll lebih jauh, sembunyikan navigasi toko
            if (currentY >= HIDE_NAV_AT && !navHidden) {
                navHidden = true;
                hide(storeNav);
            }
        }

        // Scroll ke atas
        else if (scrollingUp) {
            // Navigasi toko muncul lebih dulu. Header atas menunggu sampai mentok di atas.
            if (navHidden) {
                navHidden = false;
                show(storeNav);
            }
        }

        lastScrollY = currentY;
        ticking = false;
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(handleScroll);
            ticking = true;
        }
    }, { passive: true });

    // Setelah ukuran layar berubah, bagian yang tampil kembali ke tinggi alami.
    window.addEventListener('resize', () => {
        if (!topHidden) rest(topHeader);
        if (!navHidden) rest(storeNav);
    });
}
