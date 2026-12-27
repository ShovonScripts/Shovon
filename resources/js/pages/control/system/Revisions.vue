<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { History } from 'lucide-vue-next';

interface RevisionRow {
    id: number;
    type: string;
    record_id: number;
    user_name: string;
    changed_keys: string[];
    created_at: string | null;
    can_restore: boolean;
}

const props = defineProps<{
    revisions: {
        data: RevisionRow[];
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Revisions', href: '/control/system/revisions' },
];

const restore = (rev: RevisionRow) => {
    if (!confirm(`Restore revision #${rev.id} for ${rev.type} #${rev.record_id}?`)) return;
    router.post(route('control.system.revisions.restore', { revision: rev.id }), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Revisions — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading
                title="Revisions"
                description="Automatic snapshots captured before updates to key content records. Restoring saves the current state first."
            />

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <div v-if="props.revisions.data.length === 0" class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-8 text-center text-sm text-muted-foreground">
                No revisions recorded yet.
            </div>

            <div v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                <div v-for="rev in props.revisions.data" :key="rev.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold">
                            <span class="font-mono text-xs text-muted-foreground">#{{ rev.id }}</span>
                            {{ rev.type }} #{{ rev.record_id }}
                        </p>
                        <p class="mt-0.5 font-mono text-[11px] text-muted-foreground">{{ rev.created_at }} &middot; by {{ rev.user_name }}</p>
                    </div>
                    <Button v-if="rev.can_restore" type="button" variant="outline" size="sm" @click="restore(rev)">
                        <History class="mr-1.5 h-3.5 w-3.5" />
                        Restore
                    </Button>
                </div>
            </div>

            <div v-if="props.revisions.prev_page_url || props.revisions.next_page_url" class="flex items-center justify-between pt-2">
                <Button v-if="props.revisions.prev_page_url" as-child variant="outline" size="sm">
                    <Link :href="props.revisions.prev_page_url">Previous</Link>
                </Button>
                <span v-else />
                <Button v-if="props.revisions.next_page_url" as-child variant="outline" size="sm">
                    <Link :href="props.revisions.next_page_url">Next</Link>
                </Button>
            </div>
        </div>
    </AppLayout>
</template>
