<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface TrendPoint {
    date: string;
    label: string;
    views: number;
    downloads: number;
}

const props = defineProps<{
    days: number;
    totalViews: number;
    totalDownloads: number;
    dailyTrend: TrendPoint[];
    topPages: Array<{ path: string; views: number }>;
    topReferrers: Array<{ domain: string; views: number }>;
    downloads: Array<{ label: string; count: number }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Analytics', href: '/control/insights/analytics' },
];

const activeIndex = ref<number | null>(null);

const maxViews = computed(() => Math.max(1, ...props.dailyTrend.map((d) => d.views)));

const activePoint = computed(() => {
    if (activeIndex.value === null) return null;
    return props.dailyTrend[activeIndex.value] ?? null;
});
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
                        class="inline-flex h-9 items-center rounded-full border px-4 text-xs font-medium transition-colors"
                        :class="
                            props.days === 30
                                ? 'border-primary bg-primary text-primary-foreground shadow-xs'
                                : 'border-rule bg-paper text-ink hover:bg-accent-soft hover:text-accent-hover'
                        "
                    >
                        30 days
                    </Link>
                    <Link
                        href="/control/insights/analytics?days=90"
                        class="inline-flex h-9 items-center rounded-full border px-4 text-xs font-medium transition-colors"
                        :class="
                            props.days === 90
                                ? 'border-primary bg-primary text-primary-foreground shadow-xs'
                                : 'border-rule bg-paper text-ink hover:bg-accent-soft hover:text-accent-hover'
                        "
                    >
                        90 days
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Page views ({{ props.days }}d)</p>
                    <p class="mt-2 font-mono text-3xl font-bold text-ink">{{ props.totalViews }}</p>
                </div>
                <div class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Resume downloads ({{ props.days }}d)</p>
                    <p class="mt-2 font-mono text-3xl font-bold text-ink">{{ props.totalDownloads }}</p>
                </div>
            </div>

            <!-- 30 / 90-day Daily Trend Chart -->
            <section class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-ink">{{ props.days }}-day daily trend</h2>
                        <p class="text-xs text-ink-muted">Hover or focus any day bar to inspect page views and resume downloads.</p>
                    </div>
                    <div
                        v-if="activePoint"
                        class="inline-flex items-center gap-3 rounded-full border border-rule bg-paper-muted px-3.5 py-1 font-mono text-xs text-ink"
                    >
                        <span class="font-semibold">{{ activePoint.label }}</span>
                        <span class="text-accent-hover">{{ activePoint.views }} views</span>
                        <span class="text-google-green">{{ activePoint.downloads }} downloads</span>
                    </div>
                </div>

                <div v-if="props.dailyTrend.length > 0" class="mt-5">
                    <div class="flex h-40 items-end gap-1 border-b border-rule pb-2" role="img" :aria-label="`${props.days}-day traffic trend`">
                        <button
                            v-for="(point, idx) in props.dailyTrend"
                            :key="point.date"
                            type="button"
                            class="group relative flex h-full flex-1 flex-col justify-end rounded-t focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            :aria-label="`${point.label}: ${point.views} views, ${point.downloads} downloads`"
                            @mouseenter="activeIndex = idx"
                            @mouseleave="activeIndex = null"
                            @focus="activeIndex = idx"
                            @blur="activeIndex = null"
                        >
                            <span
                                class="block w-full rounded-t bg-google-blue/80 transition-colors group-hover:bg-primary group-focus-visible:bg-primary"
                                :style="{ height: `${Math.max(point.views > 0 ? 8 : 2, Math.round((point.views / maxViews) * 100))}%` }"
                            ></span>
                        </button>
                    </div>
                    <div class="mt-2 flex items-center justify-between font-mono text-[11px] text-ink-muted">
                        <span>{{ props.dailyTrend[0]?.label }}</span>
                        <span>{{ props.dailyTrend[Math.floor(props.dailyTrend.length / 2)]?.label }}</span>
                        <span>{{ props.dailyTrend[props.dailyTrend.length - 1]?.label }}</span>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <section class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <h2 class="text-sm font-semibold text-ink">Top pages</h2>
                    <p v-if="props.topPages.length === 0" class="mt-3 text-xs text-ink-muted">No page views recorded yet.</p>
                    <ul v-else class="mt-3 divide-y divide-rule text-sm">
                        <li v-for="row in props.topPages" :key="row.path" class="flex justify-between gap-2 py-2">
                            <span class="truncate font-mono text-xs text-ink">{{ row.path }}</span>
                            <span class="font-mono text-xs font-semibold text-ink">{{ row.views }}</span>
                        </li>
                    </ul>
                </section>

                <section class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <h2 class="text-sm font-semibold text-ink">Referrer domains</h2>
                    <p v-if="props.topReferrers.length === 0" class="mt-3 text-xs text-ink-muted">No external referrers yet.</p>
                    <ul v-else class="mt-3 divide-y divide-rule text-sm">
                        <li v-for="row in props.topReferrers" :key="row.domain" class="flex justify-between gap-2 py-2">
                            <span class="truncate font-mono text-xs text-ink">{{ row.domain }}</span>
                            <span class="font-mono text-xs font-semibold text-ink">{{ row.views }}</span>
                        </li>
                    </ul>
                </section>

                <section class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <h2 class="text-sm font-semibold text-ink">Downloads per variant</h2>
                    <p v-if="props.downloads.length === 0" class="mt-3 text-xs text-ink-muted">No downloads recorded yet.</p>
                    <ul v-else class="mt-3 divide-y divide-rule text-sm">
                        <li v-for="row in props.downloads" :key="row.label" class="flex justify-between gap-2 py-2">
                            <span class="truncate text-xs text-ink">{{ row.label }}</span>
                            <span class="font-mono text-xs font-semibold text-ink">{{ row.count }}</span>
                        </li>
                    </ul>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
