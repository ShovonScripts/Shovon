import Alpine from 'alpinejs';

function getSavedPublicTheme() {
    const stored = localStorage.getItem('appearance');
    if (stored === 'dark' || stored === 'light') {
        return stored;
    }
    const match = document.cookie.match(/(?:^|;\s*)appearance=(dark|light)\b/);
    return match ? match[1] : 'light';
}

function applyPublicTheme(mode, animate = false) {
    const next = mode === 'dark' ? 'dark' : 'light';
    const root = document.documentElement;
    if (animate && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        root.classList.add('theme-transitioning');
        window.setTimeout(() => root.classList.remove('theme-transitioning'), 340);
    }
    root.classList.toggle('dark', next === 'dark');
    localStorage.setItem('appearance', next);
    document.cookie = `appearance=${next};path=/;max-age=31536000;SameSite=Lax`;
    return next;
}

const initialMode = applyPublicTheme(getSavedPublicTheme(), false);

Alpine.store('theme', {
    mode: initialMode,
    get isDark() {
        return this.mode === 'dark';
    },
    toggle() {
        this.mode = applyPublicTheme(this.mode === 'dark' ? 'light' : 'dark', true);
    },
});

window.Alpine = Alpine;
Alpine.start();

function initGoogleMotion() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const header = document.querySelector('[data-google-header]');

    // Smooth GPU-composited scroll progress bar
    let progressBar = null;
    if (!prefersReducedMotion && document.body) {
        progressBar = document.createElement('div');
        progressBar.className = 'scroll-progress-bar print-hidden';
        progressBar.setAttribute('aria-hidden', 'true');
        document.body.appendChild(progressBar);
    }

    let scrollRafPending = false;
    const syncScrollState = () => {
        scrollRafPending = false;
        const y = window.scrollY;
        if (header) {
            header.setAttribute('data-scrolled', y > 8 ? 'true' : 'false');
        }
        if (progressBar) {
            const maxScroll = Math.max(document.documentElement.scrollHeight - window.innerHeight, 0);
            const ratio = maxScroll > 0 ? Math.min(Math.max(y / maxScroll, 0), 1) : 0;
            progressBar.style.transform = `scaleX(${ratio.toFixed(4)})`;
            progressBar.setAttribute('data-active', y > 16 ? 'true' : 'false');
        }
    };

    const onScroll = () => {
        if (!scrollRafPending) {
            scrollRafPending = true;
            window.requestAnimationFrame(syncScrollState);
        }
    };

    syncScrollState();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });

    const revealTargets = Array.from(document.querySelectorAll('[data-reveal]'));

    if (prefersReducedMotion || revealTargets.length === 0 || !('IntersectionObserver' in window)) {
        return;
    }

    const viewportLimit = window.innerHeight * 0.96;
    const pendingTargets = [];

    revealTargets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top > viewportLimit) {
            const explicitDelay = el.getAttribute('data-reveal-delay');
            if (explicitDelay) {
                el.style.setProperty('--reveal-delay', `${explicitDelay}ms`);
            }
            el.classList.add('will-reveal');
            pendingTargets.push(el);
        }
    });

    if (pendingTargets.length === 0) {
        return;
    }

    const revealElement = (el) => {
        el.classList.add('is-revealed');
        el.addEventListener(
            'transitionend',
            () => {
                el.style.removeProperty('will-change');
            },
            { once: true },
        );
    };

    const observer = new IntersectionObserver(
        (entries) => {
            let batchIndex = 0;
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    if (!el.getAttribute('data-reveal-delay') && batchIndex > 0) {
                        el.style.setProperty('--reveal-delay', `${Math.min(batchIndex * 55, 220)}ms`);
                    }
                    el.style.willChange = 'opacity, transform';
                    revealElement(el);
                    observer.unobserve(el);
                    batchIndex += 1;
                }
            });
        },
        {
            rootMargin: '0px 0px -28px 0px',
            threshold: 0.04,
        },
    );

    pendingTargets.forEach((el) => observer.observe(el));

    // Ensure elements restored by browser back/forward navigation or fast scrolling never stay hidden.
    const revealVisibleFallback = () => {
        pendingTargets.forEach((el) => {
            if (el.classList.contains('is-revealed')) {
                return;
            }
            const rect = el.getBoundingClientRect();
            if (rect.top <= window.innerHeight * 1.02) {
                revealElement(el);
                observer.unobserve(el);
            }
        });
    };

    window.addEventListener('pageshow', revealVisibleFallback);
    window.addEventListener('scroll', revealVisibleFallback, { passive: true });
}

function initMarkdownCodeBlocks() {
    const containers = Array.from(document.querySelectorAll('[data-markdown-prose]'));
    if (containers.length === 0) {
        return;
    }

    import('./lib/codeBlocks')
        .then(({ enhanceMarkdownCodeBlocks }) => {
            containers.forEach((el) => enhanceMarkdownCodeBlocks(el));
        })
        .catch(() => {
            // Keep static server-rendered <pre><code> blocks intact if async chunk fails.
        });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initGoogleMotion();
        initMarkdownCodeBlocks();
    });
} else {
    initGoogleMotion();
    initMarkdownCodeBlocks();
}
