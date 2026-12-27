<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance';
import { Moon, Sun } from 'lucide-vue-next';

interface Props {
    showLabel?: boolean;
    fullLabel?: boolean;
    class?: string;
}

withDefaults(defineProps<Props>(), {
    showLabel: true,
    fullLabel: false,
    class: '',
});

const { appearance, toggleAppearance } = useAppearance();
</script>

<template>
    <button
        type="button"
        @click="toggleAppearance"
        :aria-pressed="appearance === 'dark'"
        :aria-label="appearance === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
        :title="appearance === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
        :class="[
            'group inline-flex h-9 items-center gap-2 rounded-full border border-rule bg-paper-muted px-2 py-1 text-xs font-medium text-ink shadow-xs transition-all duration-300 ease-[cubic-bezier(0.2,0,0,1)] hover:border-primary/40 hover:bg-surface-tonal active:scale-[0.95] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring',
            $props.class,
        ]"
    >
        <span
            class="relative flex h-6 w-6 shrink-0 items-center justify-center overflow-hidden rounded-full transition-colors duration-300"
            :class="appearance === 'dark' ? 'bg-accent-soft text-accent-hover' : 'bg-google-yellow-soft text-ink'"
            aria-hidden="true"
        >
            <Sun
                class="absolute h-3.5 w-3.5 transition-all duration-400 ease-[cubic-bezier(0.2,0,0,1)]"
                :class="appearance === 'dark' ? 'scale-0 rotate-90 opacity-0' : 'scale-100 rotate-0 opacity-100'"
            />
            <Moon
                class="absolute h-3.5 w-3.5 transition-all duration-400 ease-[cubic-bezier(0.2,0,0,1)]"
                :class="appearance === 'dark' ? 'scale-100 rotate-0 opacity-100' : 'scale-0 -rotate-90 opacity-0'"
            />
        </span>

        <span v-if="showLabel" class="hidden pr-1.5 sm:inline-block">
            {{ fullLabel ? (appearance === 'dark' ? 'Dark mode' : 'Light mode') : appearance === 'dark' ? 'Dark' : 'Light' }}
        </span>
    </button>
</template>
