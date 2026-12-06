const publicSite = document.querySelector('body.public-site');

if (publicSite) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const themeButton = document.querySelector('[data-theme-toggle]');
    const themeIcon = document.querySelector('[data-theme-icon]');
    const themeLabel = document.querySelector('[data-theme-label]');
    const themeColor = document.querySelector('meta[name="theme-color"]');

    const applyTheme = (theme, persist = false) => {
        const isDark = theme === 'dark';
        document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
        publicSite.dataset.theme = isDark ? 'dark' : 'light';

        if (themeButton) {
            themeButton.setAttribute('aria-pressed', String(isDark));
            themeButton.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        }

        if (themeIcon) themeIcon.className = `bi ${isDark ? 'bi-sun-fill' : 'bi-moon-stars-fill'}`;
        if (themeLabel) themeLabel.textContent = isDark ? 'Mode terang' : 'Mode gelap';
        if (themeColor) themeColor.content = isDark ? '#101b28' : '#073d78';
        if (persist) {
            try { localStorage.setItem('umkm-public-theme', isDark ? 'dark' : 'light'); } catch {}
        }
    };

    applyTheme(document.documentElement.dataset.theme || 'light');
    themeButton?.addEventListener('click', () => {
        const nextTheme = publicSite.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme, true);
    });

    document.querySelectorAll('.business-photo img').forEach((image) => {
        const photo = image.closest('.business-photo');
        const finishLoading = () => photo?.classList.remove('is-loading');

        if (image.complete) finishLoading();
        else {
            image.addEventListener('load', finishLoading, { once: true });
            image.addEventListener('error', finishLoading, { once: true });
        }
    });

    const photoLightbox = document.querySelector('[data-photo-lightbox]');
    const photoLightboxImage = photoLightbox?.querySelector('[data-photo-lightbox-image]');
    const photoLightboxCaption = photoLightbox?.querySelector('[data-photo-lightbox-caption]');

    document.querySelectorAll('[data-image-viewer-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const image = trigger.querySelector('img');
            if (!image || !photoLightbox || !photoLightboxImage) return;

            photoLightboxImage.src = image.currentSrc || image.src;
            photoLightboxImage.alt = image.alt;
            if (photoLightboxCaption) {
                photoLightboxCaption.textContent = image.alt.replace(/^Foto\s+/i, '');
            }

            photoLightbox.showModal();
        });
    });

    photoLightbox?.querySelector('[data-photo-lightbox-close]')?.addEventListener('click', () => photoLightbox.close());
    photoLightbox?.addEventListener('click', (event) => {
        if (event.target === photoLightbox) photoLightbox.close();
    });

    document.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (reducedMotion || event.defaultPrevented || event.button !== 0) return;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            if (link.target || link.hasAttribute('download') || link.dataset.noPageTransition !== undefined) return;

            const destination = new URL(link.href, window.location.href);
            if (destination.origin !== window.location.origin) return;
            if (destination.pathname === window.location.pathname && destination.search === window.location.search) return;

            event.preventDefault();
            publicSite.classList.add('is-leaving');
            window.setTimeout(() => window.location.assign(destination.href), 190);
        });
    });

    window.addEventListener('pageshow', () => publicSite.classList.remove('is-leaving'));

    if (!reducedMotion) {
        const [{ default: Lenis }, { gsap }, { ScrollTrigger }] = await Promise.all([
            import('lenis'),
            import('gsap'),
            import('gsap/ScrollTrigger'),
        ]);
        gsap.registerPlugin(ScrollTrigger);

        const lenis = new Lenis({
            autoRaf: false,
            duration: 1.05,
            smoothWheel: true,
            syncTouch: false,
            wheelMultiplier: 0.9,
        });

        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => lenis.raf(time * 1000));
        gsap.ticker.lagSmoothing(0);
        window.addEventListener('pagehide', () => lenis.destroy(), { once: true });

        const splitWords = (element) => {
            const originalText = element.textContent.trim().replace(/\s+/g, ' ');
            element.setAttribute('aria-label', originalText);

            const wrapNode = (node) => {
                if (node.nodeType === Node.TEXT_NODE) {
                    const fragment = document.createDocumentFragment();
                    node.textContent.split(/(\s+)/).forEach((part) => {
                        if (!part) return;
                        if (/^\s+$/.test(part)) fragment.append(document.createTextNode(part));
                        else {
                            const word = document.createElement('span');
                            word.className = 'scroll-word';
                            word.setAttribute('aria-hidden', 'true');
                            word.textContent = part;
                            fragment.append(word);
                        }
                    });
                    node.replaceWith(fragment);
                } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
                    [...node.childNodes].forEach(wrapNode);
                }
            };

            [...element.childNodes].forEach(wrapNode);
            return element.querySelectorAll('.scroll-word');
        };

        document.querySelectorAll('.hero h1, .category-heading h2, .section-heading :is(h1, h2), .home-featured-heading h2, .detail-content h1').forEach((heading) => {
            const words = splitWords(heading);
            if (!words.length) return;

            gsap.fromTo(words,
                { yPercent: 115, autoAlpha: 0 },
                {
                    yPercent: 0,
                    autoAlpha: 1,
                    duration: 0.68,
                    stagger: 0.055,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: heading,
                        start: 'top 88%',
                        once: true,
                    },
                },
            );
        });

        document.querySelectorAll('.category-grid, .business-grid').forEach((grid) => {
            const cards = grid.querySelectorAll('.category-tile, .business-card');
            if (!cards.length) return;

            gsap.fromTo(cards,
                { y: 24, autoAlpha: 0, scale: 0.985 },
                {
                    y: 0,
                    autoAlpha: 1,
                    scale: 1,
                    duration: 0.62,
                    stagger: 0.045,
                    ease: 'power2.out',
                    scrollTrigger: { trigger: grid, start: 'top 88%', once: true },
                },
            );
        });

        gsap.utils.toArray('.filters, .detail-card').forEach((item) => {
            gsap.fromTo(item,
                { y: 18, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, duration: 0.55, ease: 'power2.out', scrollTrigger: { trigger: item, start: 'top 90%', once: true } },
            );
        });

        const hero = document.querySelector('.with-hero .hero');
        if (hero && window.matchMedia('(min-width: 761px)').matches) {
            gsap.to(hero, {
                '--hero-position-y': '68%',
                ease: 'none',
                scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.8 },
            });
        }
    }
}
