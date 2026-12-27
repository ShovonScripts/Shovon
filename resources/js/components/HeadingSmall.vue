<script setup lang="ts">
interface Props {
    title: string;
    description?: string;
}

defineProps<Props>();
</script>

<template>
    <header class="space-y-0.5">
        <h3 class="font-display text-base font-semibold tracking-tight text-ink">{{ title }}</h3>
        <p v-if="description" class="text-sm text-ink-muted">
            {{ description }}
        </p>
    </header>
</template>
