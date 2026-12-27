<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface DashboardStats {
    drafts: number;
    unread_messages: number;
    featured_skills_without_evidence: number;
    projects_awaiting_permission: number;
    last_backup_status: string | null;
}

interface ChecklistItem {
    label: string;
    done: boolean;
    href?: string;
}

const props = defineProps<{
    stats: DashboardStats;
    checklist: ChecklistItem[];
    isOwner: boolean;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Control Center',
        href: '/control',
    },
];
</script>

<template>
    <Head title="Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <Heading
                    title="Shovon Control Center"
                    :description="
                        props.isOwner ? 'Signed in as owner — full publishing and system access.' : 'Signed in as editor — create and edit access.'
                    "
                />
                <div class="flex flex-wrap gap-2">
                    <Link
                        href="/control/identity/profile"
                        class="inline-flex min-h-[40px] items-center rounded-full border border-rule bg-paper px-4 text-xs font-medium text-ink transition-colors hover:bg-surface-tonal"
                    >
                        Edit Profile &amp; Portrait
                    </Link>
                    <Link
                        href="/control/work/projects"
                        class="inline-flex min-h-[40px] items-center rounded-full bg-primary px-4 text-xs font-medium text-primary-foreground transition-colors hover:bg-accent-hover"
                    >
                        Manage Projects
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <Link
                    href="/control/work/projects?status=draft"
                    class="group rounded-3xl border border-rule bg-paper p-5 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md"
                >
                    <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-google-blue-soft">
                        <span class="h-2 w-2 rounded-full bg-google-blue" aria-hidden="true"></span>
                    </div>
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Drafts</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.drafts }}</p>
                    <p class="mt-1 text-xs text-ink-muted">
                        {{ props.stats.drafts === 0 ? 'All items published' : 'Unpublished items in /control' }}
                    </p>
                </Link>

                <Link
                    v-if="props.isOwner"
                    href="/control/site/inbox?status=new"
                    class="group rounded-3xl border border-rule bg-paper p-5 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md"
                >
                    <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-google-green-soft">
                        <span class="h-2 w-2 rounded-full bg-google-green" aria-hidden="true"></span>
                    </div>
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Unread messages</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.unread_messages }}</p>
                    <p class="mt-1 text-xs text-ink-muted">
                        {{ props.stats.unread_messages === 0 ? 'Inbox caught up' : 'Review in Site → Inbox' }}
                    </p>
                </Link>

                <div v-else class="rounded-3xl border border-rule bg-paper p-5 shadow-xs">
                    <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-google-green-soft">
                        <span class="h-2 w-2 rounded-full bg-google-green" aria-hidden="true"></span>
                    </div>
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Unread messages</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.unread_messages }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Owner-only inbox access</p>
                </div>

                <Link
                    href="/control/capabilities/skills?missing_evidence=1"
                    class="group rounded-3xl border border-rule bg-paper p-5 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md"
                >
                    <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-google-red-soft">
                        <span class="h-2 w-2 rounded-full bg-google-red" aria-hidden="true"></span>
                    </div>
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Skills missing evidence</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.featured_skills_without_evidence }}</p>
                    <p class="mt-1 text-xs text-ink-muted">
                        {{ props.stats.featured_skills_without_evidence === 0 ? 'All featured skills evidenced' : 'Link evidence in Skills' }}
                    </p>
                </Link>

                <Link
                    href="/control/work/projects?permission=pending"
                    class="group rounded-3xl border border-rule bg-paper p-5 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md"
                >
                    <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-google-yellow-soft">
                        <span class="h-2 w-2 rounded-full bg-google-yellow" aria-hidden="true"></span>
                    </div>
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Awaiting permission</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.projects_awaiting_permission }}</p>
                    <p class="mt-1 text-xs text-ink-muted">
                        {{ props.stats.projects_awaiting_permission === 0 ? 'No pending permissions' : 'Client/employer drafts' }}
                    </p>
                </Link>

                <Link
                    v-if="props.isOwner"
                    href="/control/system/settings"
                    class="group rounded-3xl border border-rule bg-paper p-5 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md"
                >
                    <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-surface-tonal">
                        <span class="h-2 w-2 rounded-full bg-ink-muted" aria-hidden="true"></span>
                    </div>
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Last backup</p>
                    <p class="mt-2 font-mono text-lg font-semibold text-ink">{{ props.stats.last_backup_status || 'Not configured' }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Automated schedule ready</p>
                </Link>

                <div v-else class="rounded-3xl border border-rule bg-paper p-5 shadow-xs">
                    <div class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-surface-tonal">
                        <span class="h-2 w-2 rounded-full bg-ink-muted" aria-hidden="true"></span>
                    </div>
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Last backup</p>
                    <p class="mt-2 font-mono text-lg font-semibold text-ink">{{ props.stats.last_backup_status || 'Not configured' }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Automated schedule ready</p>
                </div>
            </div>

            <section class="rounded-3xl border border-rule bg-paper p-6 shadow-xs">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-sm font-semibold tracking-wider text-ink uppercase">Content completeness checklist</h2>
                        <p class="mt-1 text-sm text-ink-muted">
                            Items the owner supplies before publishing (from <code>01-product-brief.md</code>). Missing items stay hidden publicly.
                        </p>
                    </div>
                    <Link
                        href="/control/site/media"
                        class="inline-flex min-h-[36px] shrink-0 items-center rounded-full border border-rule bg-paper-muted px-4 text-xs font-medium text-ink transition-colors hover:bg-surface-tonal"
                    >
                        Open Media Library
                    </Link>
                </div>

                <ul class="mt-4 divide-y divide-rule border-t border-rule">
                    <li v-for="item in props.checklist" :key="item.label" class="py-3 text-sm">
                        <Link
                            v-if="item.href"
                            :href="item.href"
                            class="group flex items-start justify-between gap-3 transition-colors hover:text-accent-hover"
                        >
                            <span class="flex items-start gap-3">
                                <span
                                    class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border font-mono text-[11px] font-semibold"
                                    :class="item.done ? 'border-primary bg-primary text-primary-foreground' : 'border-rule bg-paper text-transparent'"
                                    aria-hidden="true"
                                >
                                    ✓
                                </span>
                                <span class="text-ink group-hover:text-accent-hover">{{ item.label }}</span>
                            </span>
                            <span class="shrink-0 font-mono text-xs text-ink-muted group-hover:text-accent-hover">Open &rarr;</span>
                        </Link>
                        <div v-else class="flex items-start gap-3">
                            <span
                                class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full border font-mono text-[11px] font-semibold"
                                :class="item.done ? 'border-primary bg-primary text-primary-foreground' : 'border-rule bg-paper text-transparent'"
                                aria-hidden="true"
                            >
                                ✓
                            </span>
                            <span class="text-ink">{{ item.label }}</span>
                        </div>
                    </li>
                </ul>
            </section>
        </div>
    </AppLayout>
</template>
