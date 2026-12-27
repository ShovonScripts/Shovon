<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface LoginEventRow {
    id: number;
    email: string;
    succeeded: boolean;
    ip: string | null;
    user_agent: string | null;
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
    events: Paginator<LoginEventRow>;
    filters: {
        status: string;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Login history', href: '/control/system/login-history' },
];
</script>

<template>
    <Head title="Login history" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4 md:p-6">
            <Heading title="Login history" description="All sign-in attempts (retained for 180 days; times shown in Asia/Dhaka)." />

            <div class="flex flex-wrap gap-2">
                <Button :variant="props.filters.status === '' ? 'default' : 'outline'" size="sm" as-child>
                    <Link href="/control/system/login-history">All</Link>
                </Button>
                <Button :variant="props.filters.status === 'succeeded' ? 'default' : 'outline'" size="sm" as-child>
                    <Link href="/control/system/login-history?status=succeeded">Succeeded</Link>
                </Button>
                <Button :variant="props.filters.status === 'failed' ? 'default' : 'outline'" size="sm" as-child>
                    <Link href="/control/system/login-history?status=failed">Failed</Link>
                </Button>
            </div>

            <div v-if="props.events.data.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                No login attempts recorded yet.
            </div>

            <div v-else class="overflow-x-auto rounded-2xl border border-rule bg-paper shadow-xs">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-rule bg-paper-muted text-xs font-semibold tracking-wider text-ink-muted uppercase">
                        <tr>
                            <th class="px-4 py-3">Time</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Outcome</th>
                            <th class="px-4 py-3">IP address</th>
                            <th class="px-4 py-3">User agent</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        <tr v-for="item in props.events.data" :key="item.id">
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap text-ink-muted">{{ item.created_at }}</td>
                            <td class="px-4 py-3 text-ink">{{ item.email }}</td>
                            <td class="px-4 py-3">
                                <span
                                    class="inline-block rounded-full border px-2.5 py-0.5 font-mono text-xs font-medium uppercase"
                                    :class="
                                        item.succeeded
                                            ? 'border-google-green/40 bg-google-green-soft text-ink'
                                            : 'border-destructive/40 bg-google-red-soft text-destructive'
                                    "
                                >
                                    {{ item.succeeded ? 'Succeeded' : 'Failed' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-ink-muted">{{ item.ip || '—' }}</td>
                            <td class="max-w-xs truncate px-4 py-3 text-xs text-ink-muted">{{ item.user_agent || '—' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="props.events.last_page > 1" class="flex items-center justify-between border-t border-rule pt-4">
                <span class="font-mono text-xs text-ink-muted">
                    Page {{ props.events.current_page }} of {{ props.events.last_page }} ({{ props.events.total }} total)
                </span>
                <div class="flex gap-2">
                    <Button v-if="props.events.prev_page_url" variant="outline" size="sm" as-child>
                        <Link :href="props.events.prev_page_url">Previous</Link>
                    </Button>
                    <Button v-if="props.events.next_page_url" variant="outline" size="sm" as-child>
                        <Link :href="props.events.next_page_url">Next</Link>
                    </Button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
