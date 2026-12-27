<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import ConfirmDialog from '@/components/control/ConfirmDialog.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { Archive, Check, Mail, ShieldAlert, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

interface MessageRow {
    id: number;
    name: string;
    email: string;
    company: string | null;
    subject: string | null;
    message: string;
    status: 'new' | 'read' | 'archived' | 'spam';
    created_at: string | null;
}

interface PaginatedMessages {
    data: MessageRow[];
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    messages: PaginatedMessages;
    counts: Record<string, number>;
    activeFilter: string;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Inbox', href: '/control/site/inbox' },
];

const filters = [
    { key: 'all', label: 'All' },
    { key: 'new', label: 'New' },
    { key: 'read', label: 'Read' },
    { key: 'archived', label: 'Archived' },
    { key: 'spam', label: 'Spam' },
];

const confirmTarget = ref<MessageRow | null>(null);

const setStatus = (msg: MessageRow, newStatus: 'new' | 'read' | 'archived' | 'spam') => {
    router.patch(route('control.inbox.update', { contactMessage: msg.id }), { status: newStatus }, { preserveScroll: true });
};

const confirmDeleteMessage = () => {
    if (!confirmTarget.value) return;
    const msg = confirmTarget.value;
    confirmTarget.value = null;
    router.delete(route('control.inbox.destroy', { contactMessage: msg.id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Inbox — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading
                title="Inbox"
                description="Private contact form messages. Spam is retained for 30 days; genuine messages stay until you delete them."
            />

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <nav class="flex flex-wrap gap-2" aria-label="Filter messages">
                <Link
                    v-for="filter in filters"
                    :key="filter.key"
                    :href="filter.key === 'all' ? '/control/site/inbox' : `/control/site/inbox?status=${filter.key}`"
                    class="inline-flex h-9 items-center gap-2 rounded-full border px-4 text-xs font-medium transition-colors"
                    :class="
                        props.activeFilter === filter.key
                            ? 'border-primary bg-primary text-primary-foreground shadow-xs'
                            : 'border-rule bg-paper text-ink hover:bg-accent-soft hover:text-accent-hover'
                    "
                >
                    <span>{{ filter.label }}</span>
                    <span class="font-mono text-[11px] opacity-80">{{ props.counts[filter.key] ?? 0 }}</span>
                </Link>
            </nav>

            <div v-if="messages.data.length === 0" class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-8 text-center">
                <h2 class="text-base font-semibold">No messages in this view</h2>
                <p class="mt-2 text-sm text-muted-foreground">Messages submitted on your public /contact page will appear here.</p>
            </div>

            <div v-else class="space-y-3">
                <article v-for="msg in messages.data" :key="msg.id" class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-semibold">{{ msg.name }}</h2>
                                <a :href="`mailto:${msg.email}`" class="font-mono text-xs text-muted-foreground underline">
                                    {{ msg.email }}
                                </a>
                                <span v-if="msg.company" class="text-xs text-muted-foreground">&middot; {{ msg.company }}</span>
                                <span
                                    class="rounded-full px-2.5 py-0.5 font-mono text-[10px] uppercase"
                                    :class="{
                                        'bg-primary text-primary-foreground': msg.status === 'new',
                                        'border border-rule bg-paper-muted text-ink-muted': msg.status === 'read' || msg.status === 'archived',
                                        'border border-destructive/40 bg-google-red-soft text-destructive': msg.status === 'spam',
                                    }"
                                >
                                    {{ msg.status }}
                                </span>
                            </div>
                            <p v-if="msg.subject" class="mt-1 text-sm font-medium">{{ msg.subject }}</p>
                            <p class="mt-2 text-sm whitespace-pre-line text-foreground">{{ msg.message }}</p>
                            <p class="mt-2 font-mono text-[11px] text-muted-foreground">{{ msg.created_at }}</p>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                            <Button v-if="msg.status !== 'read'" type="button" variant="outline" size="sm" @click="setStatus(msg, 'read')">
                                <Check class="mr-1 h-3.5 w-3.5" />
                                Read
                            </Button>
                            <Button v-if="msg.status === 'read'" type="button" variant="outline" size="sm" @click="setStatus(msg, 'new')">
                                <Mail class="mr-1 h-3.5 w-3.5" />
                                Unread
                            </Button>
                            <Button v-if="msg.status !== 'archived'" type="button" variant="outline" size="sm" @click="setStatus(msg, 'archived')">
                                <Archive class="mr-1 h-3.5 w-3.5" />
                                Archive
                            </Button>
                            <Button v-if="msg.status !== 'spam'" type="button" variant="outline" size="sm" @click="setStatus(msg, 'spam')">
                                <ShieldAlert class="mr-1 h-3.5 w-3.5" />
                                Spam
                            </Button>
                            <Button type="button" variant="outline" size="icon" aria-label="Delete message" @click="confirmTarget = msg">
                                <Trash2 class="h-3.5 w-3.5" />
                            </Button>
                        </div>
                    </div>
                </article>
            </div>

            <div v-if="messages.prev_page_url || messages.next_page_url" class="flex items-center justify-between pt-2">
                <Button v-if="messages.prev_page_url" as-child variant="outline" size="sm">
                    <Link :href="messages.prev_page_url">Previous</Link>
                </Button>
                <span v-else />
                <Button v-if="messages.next_page_url" as-child variant="outline" size="sm">
                    <Link :href="messages.next_page_url">Next</Link>
                </Button>
            </div>
            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete message"
                :description="confirmTarget ? `Permanently delete message from '${confirmTarget.name}'?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDeleteMessage"
            />
        </div>
    </AppLayout>
</template>
