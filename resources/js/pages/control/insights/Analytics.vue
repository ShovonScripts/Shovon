<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps<{
    days: number;
    totalViews: number;
    totalDownloads: number;
    topPages: Array<{ path: string; views: number }>;
    topReferrers: Array<{ domain: string; views: number }>;
    downloads: Array<{ label: string; count: number }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Analytics', href: '/control/insights/analytics' },
];
</script>

<template>
    <Head title="Analytics — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <Heading
                    title="Analytics"
                    description="Cookieless, first-party daily counts. Bots and signed-in users are excluded; referrer stores domain only."
                />
                <div class="flex gap-2">
                    <Link
                        href="/control/insights/analytics?days=30"
                        class="inline-flex h-9 items-center border px-3 text-xs font-medium"
                        :class="props.days === 30 ? 'border-foreground bg-foreground text-background' : 'border-border hover:bg-muted'"
                    >
                        30 days
                    </Link>
                    <Link
                        href="/control/insights/analytics?days=90"
                        class="inline-flex h-9 items-center border px-3 text-xs font-medium"
                        :class="props.days === 90 ? 'border-foreground bg-foreground text-background' : 'border-border hover:bg-muted'"
                    >
                        90 days
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="border border-border bg-card p-5">
                    <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Page views ({{ props.days }}d)</p>
                    <p class="mt-2 font-mono text-3xl font-bold">{{ props.totalViews }}</p>
                </div>
                <div class="border border-border bg-card p-5">
                    <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Resume downloads ({{ props.days }}d)</p>
                    <p class="mt-2 font-mono text-3xl font-bold">{{ props.totalDownloads }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <section class="border border-border bg-card p-5">
                    <h2 class="text-sm font-semibold">Top pages</h2>
                    <p v-if="props.topPages.length === 0" class="mt-3 text-xs text-muted-foreground">No page views recorded yet.</p>
                    <ul v-else class="mt-3 divide-y divide-border text-sm">
                        <li v-for="row in props.topPages" :key="row.path" class="flex justify-between gap-2 py-2">
                            <span class="truncate font-mono text-xs">{{ row.path }}</span>
                            <span class="font-mono text-xs font-semibold">{{ row.views }}</span>
                        </li>
                    </ul>
                </section>

                <section class="border border-border bg-card p-5">
                    <h2 class="text-sm font-semibold">Referrer domains</h2>
                    <p v-if="props.topReferrers.length === 0" class="mt-3 text-xs text-muted-foreground">No external referrers yet.</p>
                    <ul v-else class="mt-3 divide-y divide-border text-sm">
                        <li v-for="row in props.topReferrers" :key="row.domain" class="flex justify-between gap-2 py-2">
                            <span class="truncate font-mono text-xs">{{ row.domain }}</span>
                            <span class="font-mono text-xs font-semibold">{{ row.views }}</span>
                        </li>
                    </ul>
                </section>

                <section class="border border-border bg-card p-5">
                    <h2 class="text-sm font-semibold">Downloads per variant</h2>
                    <p v-if="props.downloads.length === 0" class="mt-3 text-xs text-muted-foreground">No downloads recorded yet.</p>
                    <ul v-else class="mt-3 divide-y divide-border text-sm">
                        <li v-for="row in props.downloads" :key="row.label" class="flex justify-between gap-2 py-2">
                            <span class="truncate text-xs">{{ row.label }}</span>
                            <span class="font-mono text-xs font-semibold">{{ row.count }}</span>
                        </li>
                    </ul>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
