<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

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

const editingId = ref<number | null>(null);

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
});

const resetForm = () => {
    editingId.value = null;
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
    form.article_category_id = article.article_category_id;
    form.type = article.type;
    form.title = article.title;
    form.slug = article.slug;
    form.excerpt = article.excerpt ?? '';
    form.body_markdown = article.body_markdown;
    form.status = article.status;
    form.visibility = article.visibility;
    form.published_at = article.published_at ?? '';
    form.clearErrors();
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.articles.update', { article: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.articles.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteArticle = (article: ArticleRow) => {
    if (!confirm(`Delete "${article.title}"?`)) return;
    router.delete(route('control.articles.destroy', { article: article.id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Articles & Insights — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading
                title="Articles & Insights"
                description="Write articles, research notes, and documentation in Markdown. Raw HTML is stripped automatically on public pages."
            />

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-5">
                    <form class="space-y-3 rounded-2xl border border-rule bg-paper shadow-xs p-4" @submit.prevent="addCategory">
                        <h2 class="text-sm font-semibold">Categories</h2>
                        <div class="flex flex-wrap gap-1.5">
                            <span v-for="cat in categories" :key="cat.id" class="rounded-full border border-rule bg-paper-muted px-3 py-0.5 text-xs text-ink">
                                {{ cat.name }} ({{ cat.articles_count }})
                            </span>
                            <span v-if="categories.length === 0" class="text-xs text-muted-foreground">No categories yet.</span>
                        </div>
                        <div class="flex gap-2">
                            <Input v-model="categoryForm.name" type="text" placeholder="New category name" required />
                            <Button type="submit" size="sm" variant="outline" :disabled="categoryForm.processing">
                                <Plus class="h-4 w-4" />
                            </Button>
                        </div>
                        <InputError :message="categoryForm.errors.name" />
                    </form>

                    <div class="space-y-3">
                        <div v-if="articles.length === 0" class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-6 text-center text-sm text-muted-foreground">
                            No articles yet.
                        </div>
                        <div v-for="article in articles" :key="article.id" class="rounded-2xl border border-rule bg-paper shadow-xs p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold">{{ article.title }}</h3>
                                    <p class="mt-0.5 font-mono text-[11px] text-muted-foreground">
                                        {{ types[article.type] ?? article.type }} &middot; {{ article.status }} / {{ article.visibility }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 gap-1">
                                    <Button type="button" variant="outline" size="icon" @click="editArticle(article)">
                                        <Pencil class="h-3.5 w-3.5" />
                                    </Button>
                                    <Button v-if="canDelete" type="button" variant="outline" size="icon" @click="deleteArticle(article)">
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <form class="space-y-4 rounded-2xl border border-rule bg-paper shadow-xs p-5" @submit.prevent="submit">
                        <h2 class="text-sm font-semibold">{{ editingId ? 'Edit article' : 'New article' }}</h2>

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
                                <select id="art-type" v-model="form.type" class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none">
                                    <option v-for="(label, key) in types" :key="key" :value="key">{{ label }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <Label for="art-title">Title</Label>
                            <Input id="art-title" v-model="form.title" type="text" required />
                            <InputError :message="form.errors.title" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="art-excerpt">Excerpt</Label>
                            <Input id="art-excerpt" v-model="form.excerpt" type="text" placeholder="Short summary for listings and SEO" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="art-body">Markdown content</Label>
                            <textarea
                                id="art-body"
                                v-model="form.body_markdown"
                                rows="10"
                                required
                                class="w-full rounded-xl border border-rule bg-paper p-3.5 font-mono text-xs text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            />
                            <InputError :message="form.errors.body_markdown" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <Label for="art-status">Status</Label>
                                <select id="art-status" v-model="form.status" class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none">
                                    <option value="draft">Draft</option>
                                    <option value="published" :disabled="!canPublish">Published</option>
                                    <option value="archived">Archived</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>
                            <div class="space-y-1.5">
                                <Label for="art-vis">Visibility</Label>
                                <select id="art-vis" v-model="form.visibility" class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none">
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                    <option value="public">Public</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <Button type="submit" :disabled="form.processing || categories.length === 0">
                                {{ editingId ? 'Save changes' : 'Create article' }}
                            </Button>
                            <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
