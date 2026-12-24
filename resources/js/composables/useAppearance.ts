import { onMounted, ref } from 'vue';

type Appearance = 'light' | 'dark' | 'system';

// Dark mode is out of v1 (see docs/05-design-system.md).
export function updateTheme(_value: Appearance) {
    void _value;
    document.documentElement.classList.remove('dark');
}

export function initializeTheme() {
    document.documentElement.classList.remove('dark');
}

export function useAppearance() {
    const appearance = ref<Appearance>('light');

    onMounted(() => {
        initializeTheme();
    });

    function updateAppearance(value: Appearance) {
        void value;
        appearance.value = 'light';
        localStorage.setItem('appearance', 'light');
        updateTheme('light');
    }

    return {
        appearance,
        updateAppearance,
    };
}
