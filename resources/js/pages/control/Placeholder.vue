<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

const props = defineProps<{
    title: string;
    description: string;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: props.title, href: '#' },
];
</script>

<template>
    <Head :title="props.title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4 md:p-6">
            <Heading :title="props.title" :description="props.description" />
            <div class="mt-6 rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                This owner-only screen is protected and ready for implementation.
            </div>
        </div>
    </AppLayout>
</template>
