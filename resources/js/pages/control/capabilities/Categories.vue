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
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

interface CategoryRow {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    is_lead: boolean;
    sort_order: number;
    visibility: string;
    skills_count: number;
}

const props = defineProps<{
    hasProfile: boolean;
    categories: CategoryRow[];
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Skill categories', href: '/control/capabilities/categories' },
];

const formRef = ref<HTMLFormElement | null>(null);
const editingId = ref<number | null>(null);
const confirmTarget = ref<CategoryRow | null>(null);

const form = useForm({
    name: '',
    slug: '',
    description: '',
    is_lead: false as boolean,
    sort_order: 0,
    visibility: 'private',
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
    form.description = cat.description ?? '';
    form.is_lead = cat.is_lead;
    form.sort_order = cat.sort_order;
    form.visibility = cat.visibility;
    form.clearErrors();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.skill-categories.update', { skillCategory: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.skill-categories.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const confirmDelete = () => {
    if (!confirmTarget.value) return;
    const id = confirmTarget.value.id;
    confirmTarget.value = null;
    router.delete(route('control.skill-categories.destroy', { skillCategory: id }), {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === id) resetForm();
        },
    });
};
</script>

<template>
    <Head title="Skill categories — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Skill categories" description="Competency pillars grouping skills. Categories in use cannot be deleted." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <div v-if="!props.hasProfile" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create your
                <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">profile</Link> first.
            </div>

            <template v-else>
                <form ref="formRef" @submit.prevent="submit" class="space-y-4 rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit category' : 'Add category' }}</h2>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="cat_name">Name</Label>
                            <Input id="cat_name" v-model="form.name" type="text" required />
                            <InputError :message="form.errors.name" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="cat_slug">Slug (optional)</Label>
                            <Input id="cat_slug" v-model="form.slug" type="text" placeholder="auto-generated" />
                            <InputError :message="form.errors.slug" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="cat_vis">Visibility</Label>
                            <Select id="cat_vis" v-model="form.visibility">
                                <option value="private">Private</option>
                                <option value="unlisted">Unlisted</option>
                                <option value="public">Public</option>
                            </Select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="cat_sort">Sort order</Label>
                            <Input id="cat_sort" v-model.number="form.sort_order" type="number" min="0" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="cat_desc">Description</Label>
                        <Textarea id="cat_desc" v-model="form.description" rows="2" />
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-ink">
                        <input v-model="form.is_lead" type="checkbox" class="h-4 w-4 rounded border-rule accent-primary" />
                        Lead competency pillar (shown first and largest)
                    </label>

                    <div class="flex flex-wrap gap-2">
                        <Button type="submit" :disabled="form.processing">{{ editingId ? 'Update' : 'Save' }}</Button>
                        <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                    </div>
                </form>

                <div v-if="props.categories.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    No skill categories added yet.
                </div>

                <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                    <li v-for="cat in props.categories" :key="cat.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">
                                {{ cat.name }}
                                <span
                                    v-if="cat.is_lead"
                                    class="ml-2 inline-block rounded-full border border-accent-hover/30 bg-accent-soft px-2 py-0.5 font-mono text-[10px] font-semibold text-accent-hover uppercase"
                                >
                                    Lead
                                </span>
                            </p>
                            <p class="font-mono text-xs text-ink-muted">
                                {{ cat.slug }} · {{ cat.skills_count }} skills · {{ cat.visibility }} · order {{ cat.sort_order }}
                            </p>
                        </div>
                        <div class="flex shrink-0 gap-2">
                            <Button type="button" variant="outline" size="sm" @click="editCategory(cat)">Edit</Button>
                            <Button
                                v-if="props.canDelete"
                                type="button"
                                variant="destructive"
                                size="sm"
                                :disabled="cat.skills_count > 0"
                                @click="confirmTarget = cat"
                            >
                                Delete
                            </Button>
                        </div>
                    </li>
                </ul>
            </template>

            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete skill category"
                :description="confirmTarget ? `Permanently delete '${confirmTarget.name}'?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDelete"
            />
        </div>
    </AppLayout>
</template>
