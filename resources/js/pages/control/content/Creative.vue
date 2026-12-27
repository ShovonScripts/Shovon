<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import ConfirmDialog from '@/components/control/ConfirmDialog.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import { useUnsavedChanges } from '@/composables/useUnsavedChanges';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ExternalLink, Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { computed, reactive, ref } from 'vue';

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

const formRef = ref<HTMLFormElement | null>(null);
const editingId = ref<number | null>(null);
const editingPublishedSlug = ref<string | null>(null);
const searchQuery = ref('');
const filterStatus = ref('all');

const confirmState = ref<{
    title: string;
    description: string;
    action: () => void;
} | null>(null);

const galleryFiles = reactive<Record<number, File | null>>({});
const galleryAlts = reactive<Record<number, string>>({});
const galleryErrors = reactive<Record<number, string | null>>({});
const galleryBusy = reactive<Record<number, boolean>>({});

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

useUnsavedChanges(() => form.isDirty);

const publishedSlugWarning = computed(() =>
    Boolean(editingId.value && editingPublishedSlug.value && form.slug && form.slug !== editingPublishedSlug.value),
);

const permissionAllowsPublishing = computed(() => form.permission_status === 'granted' || form.permission_status === 'not_required');

const filteredWorks = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return props.works.filter((work) => {
        if (filterStatus.value !== 'all' && work.status !== filterStatus.value) {
            return false;
        }
        if (!q) return true;
        return (
            work.title.toLowerCase().includes(q) ||
            (work.category_name ?? '').toLowerCase().includes(q) ||
            (work.client_name ?? '').toLowerCase().includes(q)
        );
    });
});

const resetForm = () => {
    editingId.value = null;
    editingPublishedSlug.value = null;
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
    editingPublishedSlug.value = work.status === 'published' && work.visibility === 'public' ? work.slug : null;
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
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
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

const askDeleteWork = (work: WorkRow) => {
    confirmState.value = {
        title: 'Delete creative work',
        description: `Move "${work.title}" to trash?`,
        action: () => {
            router.delete(route('control.creative.destroy', { creativeWork: work.id }), {
                preserveScroll: true,
                onSuccess: () => {
                    if (editingId.value === work.id) resetForm();
                },
            });
        },
    };
};

const onGalleryFile = (workId: number, event: Event) => {
    const input = event.target as HTMLInputElement;
    galleryFiles[workId] = input.files?.[0] ?? null;
    galleryErrors[workId] = null;
};

const uploadGallery = (workId: number) => {
    const file = galleryFiles[workId];
    if (!file) {
        galleryErrors[workId] = 'Please select an image file.';
        return;
    }

    galleryBusy[workId] = true;
    galleryErrors[workId] = null;

    router.post(
        route('control.creative.gallery.store', { creativeWork: workId }),
        {
            image: file,
            alt: galleryAlts[workId] || 'Creative work image',
        },
        {
            forceFormData: true,
            preserveScroll: true,
            onError: (errors) => {
                galleryErrors[workId] = errors.image || errors.alt || 'Upload failed.';
            },
            onSuccess: () => {
                galleryFiles[workId] = null;
                galleryAlts[workId] = '';
            },
            onFinish: () => {
                galleryBusy[workId] = false;
            },
        },
    );
};

const askRemoveGallery = (work: WorkRow, media: GalleryImage) => {
    confirmState.value = {
        title: 'Remove image',
        description: `Remove "${media.alt}" from "${work.title}"?`,
        action: () => {
            router.delete(route('control.creative.gallery.destroy', { creativeWork: work.id, media: media.id }), {
                preserveScroll: true,
            });
        },
    };
};

const runConfirmed = () => {
    const fn = confirmState.value?.action;
    confirmState.value = null;
    fn?.();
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
                    <form class="space-y-3 rounded-2xl border border-rule bg-paper p-4 shadow-xs" @submit.prevent="addCategory">
                        <h2 class="text-sm font-semibold">Categories</h2>
                        <div class="flex flex-wrap gap-1.5">
                            <span
                                v-for="cat in categories"
                                :key="cat.id"
                                class="rounded-full border border-rule bg-paper-muted px-3 py-0.5 text-xs text-ink"
                            >
                                {{ cat.name }} ({{ cat.works_count }})
                            </span>
                            <span v-if="categories.length === 0" class="text-xs text-ink-muted">No categories yet.</span>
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
                        <div v-if="works.length > 0" class="flex gap-2">
                            <div class="relative flex-1">
                                <Search class="pointer-events-none absolute top-1/2 left-3 h-3.5 w-3.5 -translate-y-1/2 text-ink-muted" />
                                <Input v-model="searchQuery" type="search" placeholder="Search creative works..." class="h-9 pl-8 text-xs" />
                            </div>
                            <Select v-model="filterStatus" aria-label="Filter by status" class="h-9 w-32 text-xs">
                                <option value="all">All</option>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </Select>
                        </div>

                        <div
                            v-if="filteredWorks.length === 0"
                            class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-6 text-center text-sm text-ink-muted"
                        >
                            {{ works.length === 0 ? 'No creative works yet.' : 'No creative works match the current filter.' }}
                        </div>

                        <div v-for="work in filteredWorks" :key="work.id" class="space-y-3 rounded-2xl border border-rule bg-paper p-4 shadow-xs">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-sm font-semibold text-ink">{{ work.title }}</h3>
                                    <p class="mt-0.5 font-mono text-[11px] text-ink-muted">
                                        {{ work.category_name }} &middot; {{ work.status }} &middot; permission: {{ work.permission_status }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 gap-1">
                                    <Button variant="outline" size="icon" as-child title="Preview">
                                        <a :href="`/control/preview/creative/${work.id}`" target="_blank" rel="noopener noreferrer">
                                            <ExternalLink class="h-3.5 w-3.5" />
                                        </a>
                                    </Button>
                                    <Button type="button" variant="outline" size="icon" title="Edit" @click="editWork(work)">
                                        <Pencil class="h-3.5 w-3.5" />
                                    </Button>
                                    <Button v-if="canDelete" type="button" variant="outline" size="icon" title="Delete" @click="askDeleteWork(work)">
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </Button>
                                </div>
                            </div>

                            <!-- Creative Work Gallery -->
                            <div class="space-y-2 border-t border-rule pt-3">
                                <p class="text-[11px] font-semibold tracking-wider text-ink-muted uppercase">Gallery ({{ work.gallery.length }})</p>
                                <div v-if="work.gallery.length > 0" class="grid grid-cols-2 gap-2">
                                    <div v-for="img in work.gallery" :key="img.id" class="rounded-xl border border-rule bg-paper-muted p-1.5">
                                        <img :src="img.url" :alt="img.alt" class="h-20 w-full rounded-lg object-cover" />
                                        <p class="mt-1 truncate text-[10px] text-ink-muted">{{ img.alt }}</p>
                                        <button
                                            v-if="canDelete"
                                            type="button"
                                            class="mt-0.5 text-[10px] text-destructive underline underline-offset-4"
                                            @click="askRemoveGallery(work, img)"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                </div>
                                <form @submit.prevent="uploadGallery(work.id)" class="flex flex-col gap-2">
                                    <input
                                        type="file"
                                        required
                                        accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                                        class="text-xs text-ink"
                                        @change="onGalleryFile(work.id, $event)"
                                    />
                                    <div class="flex gap-2">
                                        <Input
                                            v-model="galleryAlts[work.id]"
                                            type="text"
                                            placeholder="Alt text (required)"
                                            required
                                            class="h-8 text-xs"
                                        />
                                        <Button type="submit" size="sm" variant="secondary" :disabled="Boolean(galleryBusy[work.id])">Add</Button>
                                    </div>
                                    <InputError :message="galleryErrors[work.id] ?? undefined" />
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <form ref="formRef" class="space-y-4 rounded-2xl border border-rule bg-paper p-5 shadow-xs" @submit.prevent="submit">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-semibold">{{ editingId ? 'Edit creative work' : 'New creative work' }}</h2>
                            <Button v-if="editingId" type="button" size="sm" variant="ghost" @click="resetForm">New work</Button>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <Label for="crv-cat">Category</Label>
                                <Select id="crv-cat" v-model="form.creative_category_id" required>
                                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                </Select>
                            </div>
                            <div class="space-y-1.5">
                                <Label for="crv-client">Client (optional)</Label>
                                <Input id="crv-client" v-model="form.client_name" type="text" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <Label for="crv-title">Title</Label>
                                <Input id="crv-title" v-model="form.title" type="text" required />
                                <InputError :message="form.errors.title" />
                            </div>
                            <div class="space-y-1.5">
                                <Label for="crv-slug">Slug (optional)</Label>
                                <Input id="crv-slug" v-model="form.slug" type="text" placeholder="auto-generated" />
                                <p v-if="publishedSlugWarning" class="text-xs font-medium text-destructive">
                                    Changing a published slug may break inbound links.
                                </p>
                                <InputError :message="form.errors.slug" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <Label for="crv-video">Video URL (YouTube or Vimeo only)</Label>
                            <Input id="crv-video" v-model="form.video_url" type="url" placeholder="https://www.youtube.com/watch?v=..." />
                            <InputError :message="form.errors.video_url" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="crv-desc">Description</Label>
                            <Textarea id="crv-desc" v-model="form.description" rows="4" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                            <div class="space-y-1.5">
                                <Label for="crv-perm">Permission</Label>
                                <Select id="crv-perm" v-model="form.permission_status">
                                    <option value="pending">Pending</option>
                                    <option value="granted">Granted</option>
                                    <option value="not_required">Not required</option>
                                    <option value="denied">Denied</option>
                                </Select>
                            </div>
                            <div class="space-y-1.5">
                                <Label for="crv-status">Status</Label>
                                <Select id="crv-status" v-model="form.status">
                                    <option value="draft">Draft</option>
                                    <option value="published" :disabled="!canPublish || !permissionAllowsPublishing">Published</option>
                                    <option value="archived">Archived</option>
                                </Select>
                                <InputError :message="form.errors.status" />
                            </div>
                            <div class="space-y-1.5">
                                <Label for="crv-vis">Visibility</Label>
                                <Select id="crv-vis" v-model="form.visibility">
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                    <option value="public">Public</option>
                                </Select>
                            </div>
                            <div class="space-y-1.5">
                                <Label for="crv-sort">Order</Label>
                                <Input id="crv-sort" v-model.number="form.sort_order" type="number" min="0" />
                            </div>
                        </div>

                        <p
                            v-if="!permissionAllowsPublishing"
                            class="rounded-xl border border-destructive/40 bg-google-red-soft px-3 py-2 text-xs text-destructive"
                        >
                            Publishing is blocked while permission is <strong>{{ form.permission_status }}</strong
                            >. Set permission to Granted or Not required first.
                        </p>

                        <div class="flex gap-2">
                            <Button type="submit" :disabled="form.processing || categories.length === 0">
                                {{ editingId ? 'Save changes' : 'Create creative work' }}
                            </Button>
                            <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                        </div>
                    </form>
                </div>
            </div>

            <ConfirmDialog
                :open="confirmState !== null"
                :title="confirmState?.title ?? 'Confirm'"
                :description="confirmState?.description ?? ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmState = null;"
                @confirm="runConfirmed"
            />
        </div>
    </AppLayout>
</template>
