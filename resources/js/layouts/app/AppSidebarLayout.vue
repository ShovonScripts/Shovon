<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import ToastBanner from '@/components/control/ToastBanner.vue';
import type { BreadcrumbItemType } from '@/types';
import { router } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const isNavigating = ref(false);
let unbindStart: (() => void) | null = null;
let unbindFinish: (() => void) | null = null;

onMounted(() => {
    unbindStart = router.on('start', () => {
        isNavigating.value = true;
    });
    unbindFinish = router.on('finish', () => {
        isNavigating.value = false;
    });
});

onBeforeUnmount(() => {
    unbindStart?.();
    unbindFinish?.();
});
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppContent variant="sidebar">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <div v-if="isNavigating" class="h-0.5 w-full animate-pulse bg-primary" aria-hidden="true"></div>
            <slot />
            <ToastBanner />
        </AppContent>
    </AppShell>
</template>
