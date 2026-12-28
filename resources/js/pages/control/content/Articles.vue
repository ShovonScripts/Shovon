<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import ConfirmDialog from '@/components/control/ConfirmDialog.vue';
import MarkdownCodeEditor from '@/components/control/MarkdownCodeEditor.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useUnsavedChanges } from '@/composables/useUnsavedChanges';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ExternalLink, Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface CategoryRow {
    id: number;
    name: string;
    slug: string;
    articles_count: number;
}

interface ArticleRow {
    id: number;
    article_category_id: number;
    category_name: string | null;
    type: string;
    title: string;
    slug: string;
    excerpt: string | null;
    body_markdown: string;
    status: string;
    visibility: string;
    published_at: string | null;
    cover_url: string | null;
}

const props = defineProps<{
    categories: CategoryRow[];
    articles: ArticleRow[];
    types: Record<string, string>;
    canPublish: boolean;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Articles & Insights', href: '/control/content/articles' },
];

const formRef = ref<HTMLFormElement | null>(null);
const editingId = ref<number | null>(null);
const editingPublishedSlug = ref<string | null>(null);
const confirmTarget = ref<ArticleRow | null>(null);
const searchQuery = ref('');
const filterStatus = ref<string>('all');

const filteredArticles = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();

    return props.articles.filter((article) => {
        if (filterStatus.value !== 'all' && article.status !== filterStatus.value) {
            return false;
        }
        if (!q) return true;

        return (
            article.title.toLowerCase().includes(q) ||
            (article.excerpt ?? '').toLowerCase().includes(q) ||
            (article.category_name ?? '').toLowerCase().includes(q)
        );
    });
});

const categoryForm = useForm({ name: '' });
const form = useForm({
    article_category_id: props.categories[0]?.id ?? ('' as number | ''),
    type: 'article',
    title: '',
    slug: '',
    excerpt: '',
    body_markdown: '',
    status: 'draft',
    visibility: 'private',
    published_at: '',
    cover: null as File | null,
    remove_cover: false as boolean,
});

const coverPreview = ref<string | null>(null);
const coverInputRef = ref<HTMLInputElement | null>(null);

const onCoverChange = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    form.cover = file;
    if (file) {
        form.remove_cover = false;
        coverPreview.value = URL.createObjectURL(file);
    }
};

const clearCover = () => {
    form.cover = null;
    form.remove_cover = true;
    coverPreview.value = null;
    if (coverInputRef.value) coverInputRef.value.value = '';
};

useUnsavedChanges(() => form.isDirty);

const publishedSlugWarning = computed(() =>
    Boolean(editingId.value && editingPublishedSlug.value && form.slug && form.slug !== editingPublishedSlug.value),
);

const resetForm = () => {
    editingId.value = null;
    editingPublishedSlug.value = null;
    coverPreview.value = null;
    if (coverInputRef.value) coverInputRef.value.value = '';
    form.reset();
    form.article_category_id = props.categories[0]?.id ?? '';
    form.clearErrors();
};

const addCategory = () => {
    categoryForm.post(route('control.articles.categories.store'), {
        preserveScroll: true,
        onSuccess: () => categoryForm.reset(),
    });
};

const editArticle = (article: ArticleRow) => {
    editingId.value = article.id;
    editingPublishedSlug.value = article.status === 'published' && article.visibility === 'public' ? article.slug : null;
    form.article_category_id = article.article_category_id;
    form.type = article.type;
    form.title = article.title;
    form.slug = article.slug;
    form.excerpt = article.excerpt ?? '';
    form.body_markdown = article.body_markdown;
    form.status = article.status;
    form.visibility = article.visibility;
    form.published_at = article.published_at ?? '';
    form.cover = null;
    form.remove_cover = false;
    coverPreview.value = article.cover_url;
    if (coverInputRef.value) coverInputRef.value.value = '';
    form.clearErrors();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const submit = () => {
    if (editingId.value) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(
            route('control.articles.update', { article: editingId.value }),
            {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => resetForm(),
            },
        );
    } else {
        form.transform((data) => data).post(route('control.articles.store'), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const confirmDeleteArticle = () => {
    if (!confirmTarget.value) return;
    const article = confirmTarget.value;
    confirmTarget.value = null;
    router.delete(route('control.articles.destroy', { article: article.id }), {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === article.id) resetForm();
        },
    });
};

const previewHref = (article: ArticleRow): string => {
    if (article.status === 'published' && article.visibility === 'public') {
        return `/insights/${article.slug}`;
    }

    return `/control/preview/article/${article.id}`;
};
</script>

<template>
    <Head title="Articles & Insights — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading
                title="Articles & Insights"
                description="Write blog posts, technical guides, research notes, and documentation with syntax-highlighted code blocks and live preview."
            />

            <div
                v-if="status"
                class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink"
                role="status"
            >
                {{ status }}
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
                <div class="space-y-6 xl:col-span-4">
                    <form class="space-y-3 rounded-3xl border border-rule bg-paper p-5 shadow-xs" @submit.prevent="addCategory">
                        <h2 class="text-sm font-semibold text-ink">Categories</h2>
                        <div class="flex flex-wrap gap-1.5">
                            <span
                                v-for="cat in categories"
                                :key="cat.id"
                                class="rounded-full border border-rule bg-paper-muted px-3 py-0.5 text-xs text-ink"
                            >
                                {{ cat.name }} ({{ cat.articles_count }})
                            </span>
                            <span v-if="categories.length === 0" class="text-xs text-ink-muted">No categories yet. Add one first.</span>
                        </div>
                        <div class="flex gap-2">
                            <Input v-model="categoryForm.name" type="text" placeholder="New category name" required />
                            <Button type="submit" size="sm" variant="outline" :disabled="categoryForm.processing">
                                <Plus class="h-4 w-4" />
                            </Button>
                        </div>
                        <InputError :message="categoryForm.errors.name" />
                    </form>

                    <div class="space-y-3 rounded-3xl border border-rule bg-paper p-4 shadow-xs">
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <div class="relative flex-1">
                                <Search class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-ink-muted" />
                                <Input v-model="searchQuery" type="search" placeholder="Search articles..." class="h-9 pl-8 text-xs" />
                            </div>
                            <select
                                v-model="filterStatus"
                                aria-label="Filter by status"
                                class="h-9 rounded-xl border border-rule bg-paper px-3 text-xs text-ink focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                            >
                                <option value="all">All</option>
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>

                        <div
                            v-if="filteredArticles.length === 0"
                            class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-6 text-center text-sm text-ink-muted"
                        >
                            {{ articles.length === 0 ? 'No articles yet.' : 'No articles match the current filter.' }}
                        </div>

                        <div
                            v-for="article in filteredArticles"
                            :key="article.id"
                            class="rounded-2xl border border-rule bg-paper-muted/40 p-3.5 transition-colors hover:border-primary/40"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-sm font-semibold text-ink">{{ article.title }}</h3>
                                    <p class="mt-0.5 font-mono text-[11px] text-ink-muted">
                                        {{ types[article.type] ?? article.type }} &middot; {{ article.status }} / {{ article.visibility }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 gap-1">
                                    <Button variant="outline" size="icon" as-child title="Preview / View">
                                        <a :href="previewHref(article)" target="_blank" rel="noopener noreferrer">
                                            <ExternalLink class="h-3.5 w-3.5" />
                                        </a>
                                    </Button>
                                    <Button type="button" variant="outline" size="icon" title="Edit article" @click="editArticle(article)">
                                        <Pencil class="h-3.5 w-3.5" />
                                    </Button>
                                    <Button
                                        v-if="canDelete"
                                        type="button"
                                        variant="outline"
                                        size="icon"
                                        title="Delete article"
                                        @click="confirmTarget = article"
                                    >
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="xl:col-span-8">
                    <form ref="formRef" class="space-y-4 rounded-3xl border border-rule bg-paper p-5 shadow-xs md:p-6" @submit.prevent="submit">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="font-display text-base font-semibold text-ink">{{ editingId ? 'Edit article' : 'Write new article' }}</h2>
                            <Button v-if="editingId" type="button" size="sm" variant="ghost" @click="resetForm">New article</Button>
                        </div>

                        <div class="space-y-2 rounded-2xl border border-rule bg-paper-muted/50 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <Label for="art_cover">Cover image (optional)</Label>
                                    <p class="text-xs text-ink-muted">Recommended: 1200 × 630 px (16:9) PNG, WebP, or JPG (max 3 MB).</p>
                                </div>
                                <button
                                    v-if="coverPreview"
                                    type="button"
                                    class="text-xs font-medium text-destructive hover:underline"
                                    @click="clearCover"
                                >
                                    Remove
                                </button>
                            </div>
                            <div v-if="coverPreview" class="overflow-hidden rounded-xl border border-rule bg-paper">
                                <img :src="coverPreview" alt="Article cover preview" class="aspect-[16/9] w-full max-w-md object-cover" />
                            </div>
                            <input
                                ref="coverInputRef"
                                id="art_cover"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                                class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-full file:border file:border-rule file:bg-paper file:px-4 file:py-1.5 file:text-xs file:font-medium file:text-ink hover:file:bg-surface-tonal"
                                @change="onCoverChange"
                            />
                            <InputError :message="form.errors.cover" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <Label for="art-cat">Category</Label>
                                <select
                                    id="art-cat"
                                    v-model="form.article_category_id"
                                    class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                    required
                                >
                                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                </select>
                                <InputError :message="form.errors.article_category_id" />
                            </div>
                            <div class="space-y-1.5">
                                <Label for="art-type">Type</Label>
                                <select
                                    id="art-type"
                                    v-model="form.type"
                                    class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option v-for="(label, key) in types" :key="key" :value="key">{{ label }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <Label for="art-title">Title</Label>
                                <Input
                                    id="art-title"
                                    v-model="form.title"
                                    type="text"
                                    placeholder="How I structured Laravel queues for cPanel"
                                    required
                                />
                                <InputError :message="form.errors.title" />
                            </div>
                            <div class="space-y-1.5">
                                <Label for="art-slug">Slug (optional)</Label>
                                <Input id="art-slug" v-model="form.slug" type="text" placeholder="auto-generated-from-title" />
                                <p v-if="publishedSlugWarning" class="text-xs font-medium text-destructive">
                                    Changing a published slug may break inbound links; configure a redirect if needed.
                                </p>
                                <InputError :message="form.errors.slug" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <Label for="art-excerpt">Excerpt / Summary</Label>
                            <Input
                                id="art-excerpt"
                                v-model="form.excerpt"
                                type="text"
                                placeholder="Concise summary for article cards and SEO meta description"
                            />
                            <InputError :message="form.errors.excerpt" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="art-body">Content (Markdown + Code Editor)</Label>
                            <MarkdownCodeEditor id="art-body" v-model="form.body_markdown" :rows="16" required />
                            <InputError :message="form.errors.body_markdown" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="space-y-1.5">
                                <Label for="art-status">Status</Label>
                                <select
                                    id="art-status"
                                    v-model="form.status"
                                    class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option value="draft">Draft</option>
                                    <option value="published" :disabled="!canPublish">Published</option>
                                    <option value="archived">Archived</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>
                            <div class="space-y-1.5">
                                <Label for="art-vis">Visibility</Label>
                                <select
                                    id="art-vis"
                                    v-model="form.visibility"
                                    class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                    <option value="public">Public</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <Label for="art-published">Publish date (optional)</Label>
                                <Input id="art-published" v-model="form.published_at" type="datetime-local" />
                                <InputError :message="form.errors.published_at" />
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <Button type="submit" :disabled="form.processing || categories.length === 0">
                                {{ editingId ? 'Save changes' : 'Create article' }}
                            </Button>
                            <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                        </div>
                    </form>
                </div>
            </div>

            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete article"
                :description="confirmTarget ? `Move '${confirmTarget.title}' to trash?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDeleteArticle"
            />
        </div>
    </AppLayout>
</template>
