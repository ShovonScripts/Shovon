<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import ConfirmDialog from '@/components/control/ConfirmDialog.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

interface MediaRow {
    id: number;
    name: string;
    file_name: string;
    mime_type: string;
    size: number;
    collection_name: string;
    alt: string;
    is_image: boolean;
    in_use: boolean;
    used_in: string[];
    preview_url: string;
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
    media: Paginator<MediaRow>;
    filters: { search: string };
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Media library', href: '/control/site/media' },
];

const search = ref(props.filters.search);
const editingAltId = ref<number | null>(null);
const editingAltValue = ref('');
const confirmTarget = ref<MediaRow | null>(null);

const uploadForm = useForm<{
    file: File | null;
    alt: string;
}>({
    file: null,
    alt: '',
});

const onFileChange = (event: Event) => {
    const input = event.target as HTMLInputElement;
    uploadForm.file = input.files?.[0] ?? null;
};

const upload = () => {
    uploadForm.post(route('control.media.store'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => uploadForm.reset(),
    });
};

const applySearch = () => {
    router.get('/control/site/media', { search: search.value || undefined }, { preserveState: true, replace: true });
};

const startEditAlt = (item: MediaRow) => {
    editingAltId.value = item.id;
    editingAltValue.value = item.alt;
};

const saveAlt = (id: number) => {
    router.patch(
        route('control.media.update', { media: id }),
        { alt: editingAltValue.value },
        {
            preserveScroll: true,
            onSuccess: () => {
                editingAltId.value = null;
            },
        },
    );
};

const confirmDelete = () => {
    if (!confirmTarget.value) return;
    const id = confirmTarget.value.id;
    confirmTarget.value = null;
    router.delete(route('control.media.destroy', { media: id }), {
        preserveScroll: true,
    });
};

const formatSize = (bytes: number) => {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
};
</script>

<template>
    <Head title="Media library — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-4 md:p-6">
            <Heading title="Media library" description="Private by default. Images up to 8 MB, PDFs up to 15 MB. SVG uploads are blocked." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <form
                @submit.prevent="upload"
                class="grid grid-cols-1 gap-4 rounded-2xl border border-rule bg-paper p-5 shadow-xs md:grid-cols-12 md:items-end"
            >
                <div class="grid gap-2 md:col-span-5">
                    <Label for="media_file">File (JPEG, PNG, WebP, AVIF, PDF)</Label>
                    <input
                        id="media_file"
                        type="file"
                        required
                        accept=".jpg,.jpeg,.png,.webp,.avif,.pdf,image/jpeg,image/png,image/webp,image/avif,application/pdf"
                        class="text-sm text-ink"
                        @change="onFileChange"
                    />
                    <InputError :message="uploadForm.errors.file" />
                </div>

                <div class="grid gap-2 md:col-span-5">
                    <Label for="media_alt">Alt text</Label>
                    <Input id="media_alt" v-model="uploadForm.alt" type="text" placeholder="Describe the image" />
                    <InputError :message="uploadForm.errors.alt" />
                </div>

                <div class="md:col-span-2">
                    <Button type="submit" class="w-full" :disabled="uploadForm.processing">Upload</Button>
                </div>
            </form>

            <form @submit.prevent="applySearch" class="flex gap-2">
                <Input v-model="search" type="search" placeholder="Search by filename or MIME type..." class="max-w-sm" />
                <Button type="submit" variant="outline">Search</Button>
            </form>

            <div v-if="props.media.data.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                No media files uploaded yet.
            </div>

            <div v-else class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article v-for="item in props.media.data" :key="item.id" class="flex flex-col rounded-2xl border border-rule bg-paper p-4 shadow-xs">
                    <div class="flex h-36 items-center justify-center overflow-hidden border border-rule bg-paper-muted">
                        <img v-if="item.is_image" :src="item.preview_url" :alt="item.alt || item.name" class="h-full w-full object-cover" />
                        <span v-else class="font-mono text-xs text-ink-muted uppercase">{{ item.mime_type }}</span>
                    </div>

                    <p class="mt-3 truncate font-mono text-xs text-ink">{{ item.file_name }}</p>
                    <p class="mt-0.5 font-mono text-[11px] text-ink-muted">{{ formatSize(item.size) }} · {{ item.collection_name }}</p>

                    <div v-if="item.in_use" class="mt-2 border border-rule bg-paper-muted px-2 py-1 text-xs text-ink">
                        Used in: {{ item.used_in.join(', ') }}
                    </div>

                    <div class="mt-3 border-t border-rule pt-3">
                        <div v-if="editingAltId === item.id" class="flex flex-col gap-2">
                            <Input v-model="editingAltValue" type="text" placeholder="Alt text" />
                            <div class="flex gap-2">
                                <Button type="button" size="sm" @click="saveAlt(item.id)">Save</Button>
                                <Button type="button" variant="outline" size="sm" @click="editingAltId = null">Cancel</Button>
                            </div>
                        </div>
                        <div v-else class="flex items-start justify-between gap-2">
                            <p class="text-xs text-ink-muted">Alt: {{ item.alt || '—' }}</p>
                            <button type="button" class="text-xs text-accent-hover underline underline-offset-4" @click="startEditAlt(item)">
                                Edit
                            </button>
                        </div>
                    </div>

                    <div v-if="props.canDelete" class="mt-3 flex justify-end">
                        <Button
                            type="button"
                            variant="destructive"
                            size="sm"
                            :disabled="item.in_use"
                            :title="item.in_use ? 'Cannot delete while in use' : 'Delete file'"
                            @click="confirmTarget = item"
                        >
                            Delete
                        </Button>
                    </div>
                </article>
            </div>

            <div v-if="props.media.last_page > 1" class="flex items-center justify-between border-t border-rule pt-4">
                <span class="font-mono text-xs text-ink-muted"> Page {{ props.media.current_page }} of {{ props.media.last_page }} </span>
                <div class="flex gap-2">
                    <Button v-if="props.media.prev_page_url" variant="outline" size="sm" as-child>
                        <Link :href="props.media.prev_page_url">Previous</Link>
                    </Button>
                    <Button v-if="props.media.next_page_url" variant="outline" size="sm" as-child>
                        <Link :href="props.media.next_page_url">Next</Link>
                    </Button>
                </div>
            </div>
            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete media file"
                :description="confirmTarget ? `Permanently delete '${confirmTarget.file_name}'?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDelete"
            />
        </div>
    </AppLayout>
</template>
