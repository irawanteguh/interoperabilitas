(() => {
    const page = document.querySelector('.landing');
    if (!page) {
        return;
    }

    const toggle = page.querySelector('.nav-toggle');
    const links = [...page.querySelectorAll('#site-nav a')];
    const header = page.querySelector('.site-header');
    toggle.hidden = false;

    toggle.addEventListener('click', () => {
        toggle.setAttribute('aria-expanded', String(toggle.getAttribute('aria-expanded') === 'false'));
    });

    page.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.focus();
        }
    });

    links.forEach((link) => link.addEventListener('click', () => {
        if (toggle.offsetWidth > 0) {
            toggle.setAttribute('aria-expanded', 'false');
            const section = document.querySelector(link.hash);
            section.setAttribute('tabindex', '-1');
            section.focus({ preventScroll: true });
        }
    }));

    const syncHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
    window.addEventListener('scroll', syncHeader, { passive: true });
    syncHeader();

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    links.forEach((link) => {
                        if (link.hash === '#' + entry.target.id) {
                            link.setAttribute('aria-current', 'location');
                        } else {
                            link.removeAttribute('aria-current');
                        }
                    });
                }
            });
        }, { rootMargin: '-20% 0px -55% 0px' });
        links.forEach((link) => observer.observe(document.querySelector(link.hash)));

        const reveal = new IntersectionObserver((entries, watcher) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('has-entered');
                    watcher.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        page.querySelectorAll('[data-reveal]').forEach((section) => reveal.observe(section));
    }

    const syncMotion = () => page.classList.toggle('motion-paused', document.hidden);
    document.addEventListener('visibilitychange', syncMotion);
    syncMotion();
})();
