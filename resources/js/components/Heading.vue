<script setup lang="ts">
interface Props {
    title: string;
    description?: string;
}

defineProps<Props>();
</script>

<template>
    <div class="min-w-0 flex-1 space-y-1">
        <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-[26px]">{{ title }}</h1>
        <p v-if="description" class="text-sm text-ink-muted">
            {{ description }}
        </p>
    </div>
</template>
