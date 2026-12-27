import { onMounted, onUnmounted, ref } from 'vue';

export type Appearance = 'light' | 'dark';

function readCookieTheme(): Appearance | null {
    if (typeof document === 'undefined') {
        return null;
    }
    const match = document.cookie.match(/(?:^|;\s*)appearance=(dark|light)\b/);
    return match ? (match[1] as Appearance) : null;
}

export function getSavedTheme(): Appearance {
    if (typeof window === 'undefined') {
        return 'light';
    }
    const stored = localStorage.getItem('appearance');
    if (stored === 'dark' || stored === 'light') {
        return stored;
    }
    const cookieVal = readCookieTheme();
    if (cookieVal === 'dark' || cookieVal === 'light') {
        return cookieVal;
    }
    return 'light';
}

export function applyTheme(value: Appearance, animate = false) {
    if (typeof document === 'undefined') {
        return;
    }

    const root = document.documentElement;
    if (animate && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        root.classList.add('theme-transitioning');
        window.setTimeout(() => root.classList.remove('theme-transitioning'), 340);
    }

    root.classList.toggle('dark', value === 'dark');
    localStorage.setItem('appearance', value);
    document.cookie = `appearance=${value};path=/;max-age=31536000;SameSite=Lax`;
}

export function initializeTheme(): Appearance {
    const mode = getSavedTheme();
    applyTheme(mode, false);
    return mode;
}

export function useAppearance() {
    const appearance = ref<Appearance>('light');

    const syncFromEvent = (event: Event) => {
        const custom = event as CustomEvent<Appearance>;
        if (custom.detail === 'dark' || custom.detail === 'light') {
            appearance.value = custom.detail;
        }
    };

    onMounted(() => {
        appearance.value = initializeTheme();
        window.addEventListener('shovon:theme-change', syncFromEvent);
    });

    onUnmounted(() => {
        window.removeEventListener('shovon:theme-change', syncFromEvent);
    });

    function updateAppearance(value: Appearance) {
        const next: Appearance = value === 'dark' ? 'dark' : 'light';
        appearance.value = next;
        applyTheme(next, true);
        window.dispatchEvent(new CustomEvent<Appearance>('shovon:theme-change', { detail: next }));
    }

    function toggleAppearance() {
        updateAppearance(appearance.value === 'dark' ? 'light' : 'dark');
    }

    return {
        appearance,
        updateAppearance,
        toggleAppearance,
    };
}
