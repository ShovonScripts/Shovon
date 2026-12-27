<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Download } from 'lucide-vue-next';

const props = defineProps<{
    counts: Record<string, number>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Data export', href: '/control/system/export' },
];

const csvDatasets = [
    { key: 'experiences', label: 'Experiences' },
    { key: 'skills', label: 'Skills' },
    { key: 'projects', label: 'Projects' },
    { key: 'articles', label: 'Articles' },
];
</script>

<template>
    <Head title="Data export — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading title="Data export" description="Download a portable copy of your profile data in JSON or CSV format. Owner access only." />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <section class="rounded-2xl border border-rule bg-paper shadow-xs p-6">
                    <h2 class="text-sm font-semibold">Full JSON archive</h2>
                    <p class="mt-2 text-xs text-muted-foreground">
                        Includes profile, social links, experiences, education, certifications, achievements, skills, projects, articles, and creative
                        works.
                    </p>
                    <a
                        :href="route('control.system.export.json')"
                        class="mt-5 inline-flex h-10 items-center gap-2 rounded-full bg-primary px-5 text-xs font-medium text-primary-foreground shadow-xs transition-all hover:bg-accent-hover hover:shadow-sm"
                    >
                        <Download class="h-4 w-4" />
                        Download JSON
                    </a>
                </section>

                <section class="rounded-2xl border border-rule bg-paper shadow-xs p-6">
                    <h2 class="text-sm font-semibold">CSV datasets</h2>
                    <p class="mt-2 text-xs text-muted-foreground">Export individual tables for spreadsheets or external review.</p>
                    <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <a
                            v-for="ds in csvDatasets"
                            :key="ds.key"
                            :href="`${route('control.system.export.csv')}?dataset=${ds.key}`"
                            class="inline-flex h-10 items-center justify-between rounded-xl border border-rule bg-paper px-4 text-xs font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                        >
                            <span>{{ ds.label }} ({{ props.counts[ds.key] ?? 0 }})</span>
                            <Download class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
