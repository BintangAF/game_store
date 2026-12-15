export default function headerScroll(header) {
    const topHeader = header.querySelector('[data-header-top]');
    const storeNav = header.querySelector('[data-header-store]');

    if (!topHeader || !storeNav) return;

    let lastScrollY = window.scrollY;
    let ticking = false;

    const HIDE_TOP_AT = 150;
    const HIDE_NAV_AT = 400;
    const SHOW_TOP_AT = 10;

    const TRANSITION = 'max-height 0.35s ease, opacity 0.25s ease, transform 0.35s ease';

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

        else if (scrollingDown) {
            if (currentY > HIDE_TOP_AT && !topHidden) {
                topHidden = true;
                hide(topHeader);
            }

            if (currentY >= HIDE_NAV_AT && !navHidden) {
                navHidden = true;
                hide(storeNav);
            }
        }

        else if (scrollingUp) {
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

    window.addEventListener('resize', () => {
        if (!topHidden) rest(topHeader);
        if (!navHidden) rest(storeNav);
    });
}
