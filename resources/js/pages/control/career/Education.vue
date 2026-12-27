<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import ConfirmDialog from '@/components/control/ConfirmDialog.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import { useUnsavedChanges } from '@/composables/useUnsavedChanges';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

interface EducationRow {
    id: number;
    institution: string;
    qualification: string;
    field: string | null;
    started_on: string | null;
    ended_on: string | null;
    result: string | null;
    status: string;
    visibility: string;
    published_at: string | null;
    sort_order: number;
}

const props = defineProps<{
    hasProfile: boolean;
    items: EducationRow[];
    canPublish: boolean;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Education', href: '/control/career/education' },
];

const formRef = ref<HTMLFormElement | null>(null);
const editingId = ref<number | null>(null);
const confirmTarget = ref<EducationRow | null>(null);

const form = useForm({
    institution: '',
    qualification: '',
    field: '',
    started_on: '',
    ended_on: '',
    result: '',
    status: 'draft',
    visibility: 'private',
    published_at: '',
    sort_order: 0,
});

useUnsavedChanges(() => form.isDirty);

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.clearErrors();
};

const editItem = (item: EducationRow) => {
    editingId.value = item.id;
    form.institution = item.institution;
    form.qualification = item.qualification;
    form.field = item.field ?? '';
    form.started_on = item.started_on ?? '';
    form.ended_on = item.ended_on ?? '';
    form.result = item.result ?? '';
    form.status = item.status;
    form.visibility = item.visibility;
    form.published_at = item.published_at ?? '';
    form.sort_order = item.sort_order;
    form.clearErrors();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.education.update', { education: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.education.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const confirmDelete = () => {
    if (!confirmTarget.value) return;
    const id = confirmTarget.value.id;
    confirmTarget.value = null;
    router.delete(route('control.education.destroy', { education: id }), {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === id) resetForm();
        },
    });
};
</script>

<template>
    <Head title="Education — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Education" description="Academic degrees, diplomas, and formal coursework." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <div v-if="!props.hasProfile" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create your
                <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">profile</Link> first.
            </div>

            <template v-else>
                <form ref="formRef" @submit.prevent="submit" class="space-y-4 rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit education' : 'Add education' }}</h2>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="edu_inst">Institution</Label>
                            <Input id="edu_inst" v-model="form.institution" type="text" required />
                            <InputError :message="form.errors.institution" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="edu_qual">Qualification</Label>
                            <Input id="edu_qual" v-model="form.qualification" type="text" required />
                            <InputError :message="form.errors.qualification" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="edu_field">Field of study</Label>
                            <Input id="edu_field" v-model="form.field" type="text" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="edu_result">Result (optional)</Label>
                            <Input id="edu_result" v-model="form.result" type="text" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="edu_start">Start date</Label>
                            <Input id="edu_start" v-model="form.started_on" type="date" />
                            <InputError :message="form.errors.started_on" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="edu_end">End date</Label>
                            <Input id="edu_end" v-model="form.ended_on" type="date" />
                            <InputError :message="form.errors.ended_on" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-rule pt-4 sm:grid-cols-4">
                        <div class="grid gap-2">
                            <Label for="edu_status">Status</Label>
                            <Select id="edu_status" v-model="form.status">
                                <option value="draft">Draft</option>
                                <option v-if="props.canPublish" value="published">Published</option>
                                <option value="archived">Archived</option>
                            </Select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="edu_vis">Visibility</Label>
                            <Select id="edu_vis" v-model="form.visibility">
                                <option value="private">Private</option>
                                <option value="unlisted">Unlisted</option>
                                <option value="public">Public</option>
                            </Select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="edu_published_at">Publish date</Label>
                            <Input id="edu_published_at" v-model="form.published_at" type="datetime-local" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="edu_sort">Sort order</Label>
                            <Input id="edu_sort" v-model.number="form.sort_order" type="number" min="0" />
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Button type="submit" :disabled="form.processing">{{ editingId ? 'Update' : 'Save' }}</Button>
                        <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                    </div>
                </form>

                <div v-if="props.items.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    No education entries added yet.
                </div>

                <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                    <li v-for="item in props.items" :key="item.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ item.qualification }} — {{ item.institution }}</p>
                            <p class="font-mono text-xs text-ink-muted">
                                {{ item.field || '—' }} · {{ item.started_on || '—' }} to {{ item.ended_on || '—' }} · {{ item.status }} /
                                {{ item.visibility }}
                            </p>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-2">
                            <Button variant="outline" size="sm" as-child>
                                <a :href="`/control/preview/education/${item.id}`" target="_blank" rel="noopener noreferrer">Preview</a>
                            </Button>
                            <Button type="button" variant="outline" size="sm" @click="editItem(item)">Edit</Button>
                            <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="confirmTarget = item">Delete</Button>
                        </div>
                    </li>
                </ul>
            </template>

            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete education entry"
                :description="confirmTarget ? `Move '${confirmTarget.qualification} — ${confirmTarget.institution}' to trash?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDelete"
            />
        </div>
    </AppLayout>
</template>
