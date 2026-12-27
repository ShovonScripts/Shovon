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
    works_count: number;
}

interface GalleryImage {
    id: number;
    url: string;
    alt: string;
}

interface WorkRow {
    id: number;
    creative_category_id: number;
    category_name: string | null;
    title: string;
    slug: string;
    description: string | null;
    video_url: string | null;
    client_name: string | null;
    permission_status: string;
    status: string;
    visibility: string;
    sort_order: number;
    gallery: GalleryImage[];
}

const props = defineProps<{
    categories: CategoryRow[];
    works: WorkRow[];
    canPublish: boolean;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Creative works', href: '/control/content/creative' },
];

const editingId = ref<number | null>(null);
const categoryForm = useForm({ name: '' });

const form = useForm({
    creative_category_id: props.categories[0]?.id ?? ('' as number | ''),
    title: '',
    slug: '',
    description: '',
    video_url: '',
    client_name: '',
    permission_status: 'pending',
    status: 'draft',
    visibility: 'private',
    sort_order: 0,
});

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.creative_category_id = props.categories[0]?.id ?? '';
    form.clearErrors();
};

const addCategory = () => {
    categoryForm.post(route('control.creative.categories.store'), {
        preserveScroll: true,
        onSuccess: () => categoryForm.reset(),
    });
};

const editWork = (work: WorkRow) => {
    editingId.value = work.id;
    form.creative_category_id = work.creative_category_id;
    form.title = work.title;
    form.slug = work.slug;
    form.description = work.description ?? '';
    form.video_url = work.video_url ?? '';
    form.client_name = work.client_name ?? '';
    form.permission_status = work.permission_status;
    form.status = work.status;
    form.visibility = work.visibility;
    form.sort_order = work.sort_order;
    form.clearErrors();
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.creative.update', { creativeWork: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.creative.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteWork = (work: WorkRow) => {
    if (!confirm(`Delete "${work.title}"?`)) return;
    router.delete(route('control.creative.destroy', { creativeWork: work.id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Creative works — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading
                title="Creative works"
                description="Manage design and video portfolio items. Only YouTube/Vimeo embeds are allowed, and client permission must be cleared before publishing."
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
                                {{ cat.name }} ({{ cat.works_count }})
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
                        <div v-if="works.length === 0" class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-6 text-center text-sm text-muted-foreground">
                            No creative works yet.
                        </div>
                        <div v-for="work in works" :key="work.id" class="rounded-2xl border border-rule bg-paper shadow-xs p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold">{{ work.title }}</h3>
                                    <p class="mt-0.5 font-mono text-[11px] text-muted-foreground">
                                        {{ work.category_name }} &middot; {{ work.status }} &middot; permission: {{ work.permission_status }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 gap-1">
                                    <Button type="button" variant="outline" size="icon" @click="editWork(work)">
                                        <Pencil class="h-3.5 w-3.5" />
                                    </Button>
                                    <Button v-if="canDelete" type="button" variant="outline" size="icon" @click="deleteWork(work)">
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <form class="space-y-4 rounded-2xl border border-rule bg-paper shadow-xs p-5" @submit.prevent="submit">
                        <h2 class="text-sm font-semibold">{{ editingId ? 'Edit creative work' : 'New creative work' }}</h2>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <Label for="crv-cat">Category</Label>
                                <select
                                    id="crv-cat"
                                    v-model="form.creative_category_id"
                                    class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                    required
                                >
                                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <Label for="crv-client">Client (optional)</Label>
                                <Input id="crv-client" v-model="form.client_name" type="text" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <Label for="crv-title">Title</Label>
                            <Input id="crv-title" v-model="form.title" type="text" required />
                            <InputError :message="form.errors.title" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="crv-video">Video URL (YouTube or Vimeo only)</Label>
                            <Input id="crv-video" v-model="form.video_url" type="url" placeholder="https://www.youtube.com/watch?v=..." />
                            <InputError :message="form.errors.video_url" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="crv-desc">Description</Label>
                            <textarea
                                id="crv-desc"
                                v-model="form.description"
                                rows="4"
                                class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="space-y-1.5">
                                <Label for="crv-perm">Permission</Label>
                                <select
                                    id="crv-perm"
                                    v-model="form.permission_status"
                                    class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option value="pending">Pending</option>
                                    <option value="granted">Granted</option>
                                    <option value="not_required">Not required</option>
                                    <option value="denied">Denied</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <Label for="crv-status">Status</Label>
                                <select id="crv-status" v-model="form.status" class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none">
                                    <option value="draft">Draft</option>
                                    <option value="published" :disabled="!canPublish">Published</option>
                                    <option value="archived">Archived</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>
                            <div class="space-y-1.5">
                                <Label for="crv-vis">Visibility</Label>
                                <select id="crv-vis" v-model="form.visibility" class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none">
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                    <option value="public">Public</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <Button type="submit" :disabled="form.processing || categories.length === 0">
                                {{ editingId ? 'Save changes' : 'Create creative work' }}
                            </Button>
                            <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
