<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import ConfirmDialog from '@/components/control/ConfirmDialog.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useUnsavedChanges } from '@/composables/useUnsavedChanges';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

interface CategoryRow {
    id: number;
    name: string;
    slug: string;
    sort_order: number;
    projects_count: number;
}

const props = defineProps<{
    categories: CategoryRow[];
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Project categories', href: '/control/work/project-categories' },
];

const formRef = ref<HTMLFormElement | null>(null);
const editingId = ref<number | null>(null);
const confirmTarget = ref<CategoryRow | null>(null);

const form = useForm({
    name: '',
    slug: '',
    sort_order: 0,
});

useUnsavedChanges(() => form.isDirty);

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.clearErrors();
};

const editCategory = (cat: CategoryRow) => {
    editingId.value = cat.id;
    form.name = cat.name;
    form.slug = cat.slug;
    form.sort_order = cat.sort_order;
    form.clearErrors();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.project-categories.update', { projectCategory: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.project-categories.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const confirmDelete = () => {
    if (!confirmTarget.value) return;
    const id = confirmTarget.value.id;
    confirmTarget.value = null;
    router.delete(route('control.project-categories.destroy', { projectCategory: id }), {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === id) resetForm();
        },
    });
};
</script>

<template>
    <Head title="Project categories — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Project categories" description="Group case studies. Categories with projects cannot be deleted." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <form
                ref="formRef"
                @submit.prevent="submit"
                class="grid grid-cols-1 gap-4 rounded-2xl border border-rule bg-paper p-5 shadow-xs md:grid-cols-12 md:items-end"
            >
                <div class="grid gap-2 md:col-span-4">
                    <Label for="pcat_name">Name</Label>
                    <Input id="pcat_name" v-model="form.name" type="text" required />
                    <InputError :message="form.errors.name" />
                </div>
                <div class="grid gap-2 md:col-span-3">
                    <Label for="pcat_slug">Slug (optional)</Label>
                    <Input id="pcat_slug" v-model="form.slug" type="text" placeholder="auto-generated" />
                    <InputError :message="form.errors.slug" />
                </div>
                <div class="grid gap-2 md:col-span-2">
                    <Label for="pcat_sort">Order</Label>
                    <Input id="pcat_sort" v-model.number="form.sort_order" type="number" min="0" />
                </div>
                <div class="flex gap-2 md:col-span-3">
                    <Button type="submit" class="flex-1" :disabled="form.processing">{{ editingId ? 'Update' : 'Add' }}</Button>
                    <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                </div>
            </form>

            <div v-if="props.categories.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                No project categories added yet.
            </div>

            <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                <li v-for="cat in props.categories" :key="cat.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-semibold text-ink">{{ cat.name }}</p>
                        <p class="font-mono text-xs text-ink-muted">
                            {{ cat.slug }} · {{ cat.projects_count }} projects · order {{ cat.sort_order }}
                        </p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <Button type="button" variant="outline" size="sm" @click="editCategory(cat)">Edit</Button>
                        <Button
                            v-if="props.canDelete"
                            type="button"
                            variant="destructive"
                            size="sm"
                            :disabled="cat.projects_count > 0"
                            @click="confirmTarget = cat"
                        >
                            Delete
                        </Button>
                    </div>
                </li>
            </ul>

            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete project category"
                :description="confirmTarget ? `Delete '${confirmTarget.name}'?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDelete"
            />
        </div>
    </AppLayout>
</template>
