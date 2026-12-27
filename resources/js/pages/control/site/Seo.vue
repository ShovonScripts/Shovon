<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import ConfirmDialog from '@/components/control/ConfirmDialog.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ExternalLink, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

interface PageSeoRow {
    page_key: string;
    label: string;
    title: string;
    description: string;
    canonical_url: string;
    noindex: boolean;
}

interface RedirectRow {
    id: number;
    from_path: string;
    to_path: string;
    code: number;
}

const props = defineProps<{
    pages: PageSeoRow[];
    redirects: RedirectRow[];
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'SEO & Redirects', href: '/control/site/seo' },
];

const savePage = (page: PageSeoRow) => {
    router.post(
        route('control.seo.pages.upsert'),
        {
            page_key: page.page_key,
            title: page.title || null,
            description: page.description || null,
            canonical_url: page.canonical_url || null,
            noindex: page.noindex,
        },
        { preserveScroll: true },
    );
};

const redirectForm = useForm({
    from_path: '',
    to_path: '',
    code: 301,
});

const addRedirect = () => {
    redirectForm.post(route('control.seo.redirects.store'), {
        preserveScroll: true,
        onSuccess: () => redirectForm.reset('from_path', 'to_path'),
    });
};

const confirmTarget = ref<RedirectRow | null>(null);

const confirmDeleteRedirect = () => {
    if (!confirmTarget.value) return;
    const item = confirmTarget.value;
    confirmTarget.value = null;
    router.delete(route('control.seo.redirects.destroy', { redirect: item.id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="SEO & Redirects — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <Heading
                    title="SEO & Redirects"
                    description="Manage per-page metadata overrides, inspect sitemap/robots output, and configure 301/302 URL redirects."
                />
                <div class="flex shrink-0 flex-wrap gap-2">
                    <a
                        href="/sitemap.xml"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex h-9 items-center gap-1.5 rounded-full border border-rule bg-paper px-4 text-xs font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                    >
                        <span>sitemap.xml</span>
                        <ExternalLink class="h-3.5 w-3.5" />
                    </a>
                    <a
                        href="/robots.txt"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex h-9 items-center gap-1.5 rounded-full border border-rule bg-paper px-4 text-xs font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                    >
                        <span>robots.txt</span>
                        <ExternalLink class="h-3.5 w-3.5" />
                    </a>
                </div>
            </div>

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <section class="space-y-4">
                <h2 class="text-base font-semibold">Page metadata overrides</h2>
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    <form
                        v-for="page in props.pages"
                        :key="page.page_key"
                        class="space-y-3 rounded-2xl border border-rule bg-paper p-4 shadow-xs"
                        @submit.prevent="savePage(page)"
                    >
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold">{{ page.label }}</h3>
                            <span class="font-mono text-[11px] text-muted-foreground">{{ page.page_key }}</span>
                        </div>

                        <div class="space-y-1">
                            <Label :for="`seo-title-${page.page_key}`" class="text-xs">Title override</Label>
                            <Input
                                :id="`seo-title-${page.page_key}`"
                                v-model="page.title"
                                type="text"
                                placeholder="Leave blank for automatic title"
                            />
                        </div>

                        <div class="space-y-1">
                            <Label :for="`seo-desc-${page.page_key}`" class="text-xs">Meta description</Label>
                            <Textarea
                                :id="`seo-desc-${page.page_key}`"
                                v-model="page.description"
                                rows="2"
                                placeholder="Concise summary for search engines and link previews"
                                class="text-xs"
                            />
                        </div>

                        <div class="space-y-1">
                            <Label :for="`seo-canon-${page.page_key}`" class="text-xs">Canonical URL (optional)</Label>
                            <Input :id="`seo-canon-${page.page_key}`" v-model="page.canonical_url" type="url" placeholder="https://example.com/..." />
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 text-xs">
                                <input
                                    v-model="page.noindex"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-rule text-primary focus:ring-primary/30"
                                />
                                <span>noindex</span>
                            </label>
                            <Button type="submit" size="sm" variant="outline">Save</Button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-6 border-t border-border pt-6 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <h2 class="text-base font-semibold">Redirects</h2>
                    <p v-if="redirects.length === 0" class="mt-2 text-sm text-muted-foreground">No redirects configured yet.</p>

                    <div v-else class="mt-3 divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                        <div v-for="item in redirects" :key="item.id" class="flex items-center justify-between gap-4 p-3">
                            <div class="min-w-0 flex-1 font-mono text-xs">
                                <span class="font-semibold">{{ item.from_path }}</span>
                                <span class="mx-2 text-muted-foreground">&rarr;</span>
                                <span>{{ item.to_path }}</span>
                                <span class="ml-2 rounded-full border border-rule bg-paper-muted px-2.5 py-0.5 text-[10px]">{{ item.code }}</span>
                            </div>
                            <Button
                                v-if="canDelete"
                                type="button"
                                variant="outline"
                                size="icon"
                                aria-label="Delete redirect"
                                @click="confirmTarget = item"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                            </Button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <form class="space-y-3 rounded-2xl border border-rule bg-paper p-5 shadow-xs" @submit.prevent="addRedirect">
                        <h3 class="text-sm font-semibold">Add redirect</h3>

                        <div class="space-y-1">
                            <Label for="redir-from" class="text-xs">From path</Label>
                            <Input id="redir-from" v-model="redirectForm.from_path" type="text" placeholder="/old-slug" required />
                            <InputError :message="redirectForm.errors.from_path" />
                        </div>

                        <div class="space-y-1">
                            <Label for="redir-to" class="text-xs">To path or URL</Label>
                            <Input id="redir-to" v-model="redirectForm.to_path" type="text" placeholder="/projects/new-slug" required />
                            <InputError :message="redirectForm.errors.to_path" />
                        </div>

                        <div class="space-y-1">
                            <Label for="redir-code" class="text-xs">HTTP status</Label>
                            <Select id="redir-code" v-model.number="redirectForm.code">
                                <option :value="301">301 (Permanent)</option>
                                <option :value="302">302 (Temporary)</option>
                            </Select>
                        </div>

                        <Button type="submit" class="w-full" :disabled="redirectForm.processing">
                            <Plus class="mr-2 h-4 w-4" />
                            Add redirect
                        </Button>
                    </form>
                </div>
            </section>
            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete redirect"
                :description="confirmTarget ? `Delete redirect from '${confirmTarget.from_path}'?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDeleteRedirect"
            />
        </div>
    </AppLayout>
</template>
