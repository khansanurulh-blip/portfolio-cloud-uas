(() => {
    const header = document.querySelector('.site-header');
    const mainNav = document.querySelector('.main-nav');
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = Array.from(document.querySelectorAll('.main-nav .nav-link'));
    const sections = Array.from(document.querySelectorAll('main section[id]'));

    if (!header || !mainNav || navLinks.length === 0 || sections.length === 0) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let lockedSectionId = null;
    let suppressNavActive = false;
    let scrollFrame = 0;
    let scrollStopTimer = 0;

    function setActiveLink(sectionId) {
        navLinks.forEach((link) => {
            const active = link.hash === `#${sectionId}`;
            link.classList.toggle('active', active);
            if (active) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    }

    function getCurrentSectionId() {
        const activationLine = header.getBoundingClientRect().height + 18;
        let current = sections[0];

        for (const section of sections) {
            if (section.getBoundingClientRect().top <= activationLine) current = section;
            else break;
        }

        // At the very bottom of the document, the last section is active even
        // when its heading is shorter than the available viewport.
        const atPageBottom = window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 3;
        if (atPageBottom) current = sections[sections.length - 1];

        return current.id;
    }

    function updateActiveFromScroll() {
        if (!lockedSectionId && !suppressNavActive) {
            setActiveLink(getCurrentSectionId());
        }
    }

    function scheduleScrollUpdate() {
        if (scrollFrame) cancelAnimationFrame(scrollFrame);
        scrollFrame = requestAnimationFrame(() => {
            scrollFrame = 0;
            updateActiveFromScroll();
        });

        // Fallback for browsers that do not emit the scrollend event.
        if (lockedSectionId) {
            window.clearTimeout(scrollStopTimer);
            scrollStopTimer = window.setTimeout(() => {
                if (!lockedSectionId) return;
                const requestedId = lockedSectionId;
                lockedSectionId = null;
                const requestedSection = document.getElementById(requestedId);
                if (requestedSection) {
                    const offset = header.getBoundingClientRect().height;
                    const sectionTop = requestedSection.getBoundingClientRect().top;
                    if (Math.abs(sectionTop - offset) < 90 || sectionTop < offset) {
                        setActiveLink(requestedId);
                        return;
                    }
                }
                updateActiveFromScroll();
            }, 220);
        }
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', () => {
            const open = mainNav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(open));
        });
    }

    mainNav.addEventListener('click', (event) => {
        const link = event.target.closest('a[href^="#"]');
        if (!link) return;

        const targetId = link.hash.slice(1);
        const target = document.getElementById(targetId);
        const isSectionMenu = link.classList.contains('nav-link');

        if (target && isSectionMenu) {
            suppressNavActive = false;
            // Prevent the browser's default anchor jump; otherwise it can run
            // alongside scrollIntoView and create a visible double-scroll.
            event.preventDefault();
            if (window.location.hash !== link.hash) {
                window.history.pushState({ sectionId: targetId }, '', link.hash);
            }
            lockedSectionId = targetId;
            setActiveLink(targetId);

            // Use one smooth scroll operation. The active state is locked to
            // the clicked item until scrolling finishes, preventing flicker.
            const headerHeight = header.getBoundingClientRect().height;
            const sectionTop = window.scrollY + target.getBoundingClientRect().top;
            const targetPosition = sectionTop - headerHeight - 14;

            window.scrollTo({
                top: Math.max(0, targetPosition),
                behavior: prefersReducedMotion ? 'auto' : 'smooth'
            });

            const targetAlreadyInPlace = Math.abs(
                target.getBoundingClientRect().top - header.getBoundingClientRect().height
            ) < 4;
            if (targetAlreadyInPlace) lockedSectionId = null;
        }

        mainNav.classList.remove('is-open');
        if (menuToggle) menuToggle.setAttribute('aria-expanded', 'false');
    });

    // Tombol CTA tidak mengaktifkan menu navigasi.
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href^="#"]');

        if (!link || link.classList.contains('nav-link')) return;

        const targetId = link.hash.slice(1);
        const target = document.getElementById(targetId);

        if (!target) return;

        const targetSection = target.closest('main section[id]');

        if (!targetSection) return;

        suppressNavActive = true;
        lockedSectionId = null;

        window.clearTimeout(scrollStopTimer);

        setActiveLink(null);
    });

    window.addEventListener('scroll', scheduleScrollUpdate, { passive: true });
    window.addEventListener('scrollend', () => {
        if (lockedSectionId) {
            const id = lockedSectionId;
            lockedSectionId = null;
            window.clearTimeout(scrollStopTimer);
            setActiveLink(id);
        } else {
            updateActiveFromScroll();
        }
    }, { passive: true });

    function restoreSectionFromHistory() {
        const id = window.location.hash.slice(1);
        const target = sections.find((section) => section.id === id);
        if (target) {
            lockedSectionId = null;

            if (!suppressNavActive) {
                setActiveLink(id);
            }

            target.scrollIntoView({ behavior: 'auto', block: 'start' });
        } else {
            updateActiveFromScroll();
        }
    }

    window.addEventListener('hashchange', restoreSectionFromHistory);
    window.addEventListener('popstate', restoreSectionFromHistory);

    const initialId = window.location.hash.slice(1);
    if (sections.some((section) => section.id === initialId)) setActiveLink(initialId);
    else setActiveLink(getCurrentSectionId());
})();
