<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Download, Trash2, Upload } from 'lucide-vue-next';

interface DocumentRow {
    id: number;
    title: string;
    type: string;
    visibility: string;
    original_name: string;
    size_kb: number;
    created_at: string | null;
}

const props = defineProps<{
    hasProfile: boolean;
    documents: DocumentRow[];
    types: Record<string, string>;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Documents', href: '/control/content/documents' },
];

const form = useForm<{
    title: string;
    type: string;
    visibility: string;
    file: File | null;
}>({
    title: '',
    type: 'certificate',
    visibility: 'private',
    file: null,
});

const onFileChange = (event: Event) => {
    const input = event.target as HTMLInputElement;
    form.file = input.files?.[0] ?? null;
};

const submit = () => {
    form.post(route('control.documents.store'), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => form.reset(),
    });
};

const remove = (doc: DocumentRow) => {
    if (!confirm(`Delete "${doc.title}"?`)) return;
    router.delete(route('control.documents.destroy', { document: doc.id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Documents — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading
                title="Documents"
                description="Upload supporting certificates, reference letters, and private documents. Stored on the private disk by default (max 15 MB)."
            />

            <div v-if="status" class="border border-border bg-muted px-4 py-2.5 text-sm text-foreground">
                {{ status }}
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-3 lg:col-span-7">
                    <div v-if="documents.length === 0" class="border border-dashed border-border p-6 text-center text-sm text-muted-foreground">
                        No documents uploaded yet.
                    </div>
                    <div v-for="doc in documents" :key="doc.id" class="flex items-center justify-between gap-4 border border-border bg-card p-4">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold">{{ doc.title }}</p>
                            <p class="font-mono text-[11px] text-muted-foreground">
                                {{ props.types[doc.type] ?? doc.type }} &middot; {{ doc.visibility }} &middot; {{ doc.size_kb }} KB &middot;
                                {{ doc.created_at }}
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-1.5">
                            <a
                                :href="route('control.documents.download', { document: doc.id })"
                                class="inline-flex h-8 items-center gap-1 border border-input bg-background px-2.5 text-xs font-medium hover:bg-muted"
                            >
                                <Download class="h-3.5 w-3.5" />
                                Download
                            </a>
                            <Button v-if="props.canDelete" type="button" variant="outline" size="icon" @click="remove(doc)">
                                <Trash2 class="h-3.5 w-3.5" />
                            </Button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <form class="space-y-3 border border-border bg-card p-5" @submit.prevent="submit">
                        <h2 class="text-sm font-semibold">Upload document</h2>
                        <div class="space-y-1">
                            <Label for="doc-title" class="text-xs">Title</Label>
                            <Input id="doc-title" v-model="form.title" type="text" required />
                            <InputError :message="form.errors.title" />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <Label for="doc-type" class="text-xs">Type</Label>
                                <select id="doc-type" v-model="form.type" class="h-10 w-full border border-input bg-background px-3 text-sm">
                                    <option v-for="(label, key) in props.types" :key="key" :value="key">{{ label }}</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <Label for="doc-vis" class="text-xs">Visibility</Label>
                                <select id="doc-vis" v-model="form.visibility" class="h-10 w-full border border-input bg-background px-3 text-sm">
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                    <option value="public">Public</option>
                                </select>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <Label for="doc-file" class="text-xs">File (PDF, DOC, DOCX, TXT, PNG, JPG, WebP)</Label>
                            <input id="doc-file" type="file" required class="w-full text-xs" @change="onFileChange" />
                            <InputError :message="form.errors.file" />
                        </div>
                        <Button type="submit" class="w-full" :disabled="form.processing || !hasProfile">
                            <Upload class="mr-2 h-4 w-4" />
                            Upload
                        </Button>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
