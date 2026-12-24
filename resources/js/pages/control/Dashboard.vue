<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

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
            <Heading
                title="Shovon Control Center"
                :description="
                    props.isOwner ? 'Signed in as owner — full publishing and system access.' : 'Signed in as editor — create and edit access.'
                "
            />

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="border border-rule bg-paper p-4">
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Drafts</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.drafts }}</p>
                    <p class="mt-1 text-xs text-ink-muted">No drafts yet</p>
                </div>

                <div class="border border-rule bg-paper p-4">
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Unread messages</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.unread_messages }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Inbox opens in Phase 5</p>
                </div>

                <div class="border border-rule bg-paper p-4">
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Skills missing evidence</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.featured_skills_without_evidence }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Skills module opens in Phase 3</p>
                </div>

                <div class="border border-rule bg-paper p-4">
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Awaiting permission</p>
                    <p class="mt-2 font-mono text-2xl font-semibold text-ink">{{ props.stats.projects_awaiting_permission }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Projects module opens in Phase 3</p>
                </div>

                <div class="border border-rule bg-paper p-4">
                    <p class="text-xs font-medium tracking-wider text-ink-muted uppercase">Last backup</p>
                    <p class="mt-2 font-mono text-lg font-semibold text-ink">{{ props.stats.last_backup_status || 'Not configured' }}</p>
                    <p class="mt-1 text-xs text-ink-muted">Scheduled in Phase 5</p>
                </div>
            </div>

            <section class="border border-rule bg-paper p-5">
                <h2 class="text-sm font-semibold tracking-wider text-ink uppercase">Content completeness checklist</h2>
                <p class="mt-1 text-sm text-ink-muted">
                    Items the owner supplies before publishing (from <code>01-product-brief.md</code>). Missing items stay hidden publicly.
                </p>

                <ul class="mt-4 divide-y divide-rule border-t border-rule">
                    <li v-for="item in props.checklist" :key="item.label" class="flex items-start gap-3 py-3 text-sm">
                        <span
                            class="mt-0.5 inline-flex h-4 w-4 shrink-0 items-center justify-center border border-rule font-mono text-[10px]"
                            :class="item.done ? 'border-ink bg-ink text-paper' : 'bg-paper text-transparent'"
                            aria-hidden="true"
                        >
                            ✓
                        </span>
                        <span class="text-ink">{{ item.label }}</span>
                    </li>
                </ul>
            </section>
        </div>
    </AppLayout>
</template>
