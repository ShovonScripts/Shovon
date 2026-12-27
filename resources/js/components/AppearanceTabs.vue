<script setup lang="ts">
import ThemeToggle from '@/components/ThemeToggle.vue';
import { useAppearance } from '@/composables/useAppearance';

interface Props {
    class?: string;
}

defineProps<Props>();

const { appearance } = useAppearance();
</script>

<template>
    <div :class="['flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-rule bg-paper-muted p-4', $props.class]">
        <div>
            <p class="text-sm font-medium text-ink">
                Current theme: <span class="font-semibold text-accent-hover">{{ appearance === 'dark' ? 'Dark mode' : 'Light mode' }}</span>
            </p>
            <p class="mt-0.5 text-xs text-ink-muted">Switch smoothly between Light and Dark mode across the entire site and Control Center.</p>
        </div>
        <ThemeToggle :show-label="true" :full-label="true" class="h-10 px-3" />
    </div>
</template>
