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
    const header = document.querySelector('[data-google-header]');
    if (header) {
        const syncHeaderState = () => {
            header.setAttribute('data-scrolled', window.scrollY > 8 ? 'true' : 'false');
        };
        syncHeaderState();
        window.addEventListener('scroll', syncHeaderState, { passive: true });
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealTargets = Array.from(document.querySelectorAll('[data-reveal]'));

    if (prefersReducedMotion || revealTargets.length === 0 || !('IntersectionObserver' in window)) {
        return;
    }

    const viewportLimit = window.innerHeight * 0.94;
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

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            rootMargin: '0px 0px -36px 0px',
            threshold: 0.06,
        },
    );

    pendingTargets.forEach((el) => observer.observe(el));

    // Ensure elements restored by browser back/forward navigation or late layout shifts never stay hidden.
    window.addEventListener('pageshow', () => {
        pendingTargets.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top <= window.innerHeight) {
                el.classList.add('is-revealed');
                observer.unobserve(el);
            }
        });
    });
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
