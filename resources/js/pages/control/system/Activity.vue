<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface ActivityRow {
    id: number;
    log_name: string | null;
    event: string | null;
    description: string;
    causer_name: string | null;
    causer_email: string | null;
    properties: Record<string, unknown>;
    created_at: string | null;
}

interface Paginator<T> {
    data: T[];
    prev_page_url: string | null;
    next_page_url: string | null;
    current_page: number;
    last_page: number;
    total: number;
}

const props = defineProps<{
    activities: Paginator<ActivityRow>;
    filters: {
        log: string;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Activity log', href: '/control/system/activity' },
];
</script>

<template>
    <Head title="Activity log" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4 md:p-6">
            <Heading title="Activity log" description="System and authentication events (times shown in Asia/Dhaka)." />

            <div v-if="props.activities.data.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                No activity records logged yet.
            </div>

            <div v-else class="overflow-x-auto rounded-2xl border border-rule bg-paper shadow-xs">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-rule bg-paper-muted text-xs font-semibold tracking-wider text-ink-muted uppercase">
                        <tr>
                            <th class="px-4 py-3">Time</th>
                            <th class="px-4 py-3">Log</th>
                            <th class="px-4 py-3">Event</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Actor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        <tr v-for="item in props.activities.data" :key="item.id">
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap text-ink-muted">{{ item.created_at }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-ink">{{ item.log_name || 'default' }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-ink">{{ item.event || '—' }}</td>
                            <td class="px-4 py-3 text-ink">{{ item.description }}</td>
                            <td class="px-4 py-3 text-ink-muted">{{ item.causer_email || item.causer_name || 'System' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="props.activities.last_page > 1" class="flex items-center justify-between border-t border-rule pt-4">
                <span class="font-mono text-xs text-ink-muted">
                    Page {{ props.activities.current_page }} of {{ props.activities.last_page }} ({{ props.activities.total }} total)
                </span>
                <div class="flex gap-2">
                    <Button v-if="props.activities.prev_page_url" variant="outline" size="sm" as-child>
                        <Link :href="props.activities.prev_page_url">Previous</Link>
                    </Button>
                    <Button v-if="props.activities.next_page_url" variant="outline" size="sm" as-child>
                        <Link :href="props.activities.next_page_url">Next</Link>
                    </Button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
