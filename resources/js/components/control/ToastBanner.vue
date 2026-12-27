<script setup lang="ts">
import type { SharedData } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { CheckCircle2, X } from 'lucide-vue-next';
import { onBeforeUnmount, ref, watch } from 'vue';

const page = usePage<SharedData>();
const visibleMessage = ref<string | null>(null);
let timer: number | undefined;

const showToast = (msg: string | null | undefined) => {
    if (!msg) return;
    visibleMessage.value = msg;
    if (timer) {
        window.clearTimeout(timer);
    }
    timer = window.setTimeout(() => {
        visibleMessage.value = null;
    }, 4500);
};

watch(
    () => page.props.flash?.status,
    (next) => {
        if (next) {
            showToast(next);
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    if (timer) {
        window.clearTimeout(timer);
    }
});
</script>

<template>
    <div
        v-if="visibleMessage"
        role="status"
        aria-live="polite"
        class="fixed right-4 bottom-4 z-50 flex max-w-md animate-in items-center gap-3 rounded-full border border-google-green/40 bg-paper px-4 py-2.5 text-sm font-medium text-ink shadow-lg duration-200 fade-in slide-in-from-bottom-2"
    >
        <CheckCircle2 class="h-4 w-4 shrink-0 text-google-green" aria-hidden="true" />
        <span class="truncate">{{ visibleMessage }}</span>
        <button
            type="button"
            aria-label="Dismiss notification"
            class="ml-1 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
            @click="visibleMessage = null"
        >
            <X class="h-3.5 w-3.5" aria-hidden="true" />
        </button>
    </div>
</template>
