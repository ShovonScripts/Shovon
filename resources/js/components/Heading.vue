<script setup lang="ts">
import { Separator } from '@/components/ui/separator';

interface Props {
    title: string;
    description?: string;
}

defineProps<Props>();
</script>

<template>
    <div class="mb-2 space-y-1">
        <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-[26px]">{{ title }}</h1>
        <p v-if="description" class="text-sm text-ink-muted">
            {{ description }}
        </p>
    </div>
    <Separator class="my-4 bg-rule" />
</template>
