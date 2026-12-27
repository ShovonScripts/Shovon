<script setup lang="ts">
interface Props {
    class?: string;
}

defineProps<Props>();
</script>

<template>
    <div class="flex size-8 shrink-0 items-center justify-center rounded-xl border border-rule bg-paper shadow-xs">
        <span class="grid grid-cols-2 gap-0.5" aria-hidden="true">
            <span class="h-1.5 w-1.5 rounded-full bg-google-blue"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-google-red"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-google-yellow"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-google-green"></span>
        </span>
    </div>
    <div class="ml-1.5 grid flex-1 text-left text-sm">
        <span class="mb-0.5 truncate leading-none font-semibold text-ink">SHOVON</span>
        <span class="truncate text-[11px] leading-none text-ink-muted">Control Center</span>
    </div>
</template>
