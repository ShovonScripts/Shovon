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
import { computed, onBeforeUnmount, reactive, ref } from 'vue';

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
    logo_url: string | null;
    logo_alt: string;
    campus_url: string | null;
    campus_alt: string;
}

type MediaSlot = 'logo' | 'campus';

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
const logoInputRef = ref<HTMLInputElement | null>(null);
const campusInputRef = ref<HTMLInputElement | null>(null);

const mediaPreviews = reactive<Record<MediaSlot, string | null>>({
    logo: null,
    campus: null,
});

const editingItem = computed(() => props.items.find((item) => item.id === editingId.value) ?? null);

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
    logo: null as File | null,
    logo_alt: '',
    remove_logo: false as boolean,
    campus: null as File | null,
    campus_alt: '',
    remove_campus: false as boolean,
});

useUnsavedChanges(() => form.isDirty);

const revokeSlotPreview = (slot: MediaSlot) => {
    if (mediaPreviews[slot]) {
        URL.revokeObjectURL(mediaPreviews[slot]!);
        mediaPreviews[slot] = null;
    }
};

const resetFileInputs = () => {
    revokeSlotPreview('logo');
    revokeSlotPreview('campus');
    if (logoInputRef.value) logoInputRef.value.value = '';
    if (campusInputRef.value) campusInputRef.value.value = '';
};

const onMediaFileChange = (slot: MediaSlot, event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    revokeSlotPreview(slot);
    if (slot === 'logo') {
        form.logo = file;
        if (file) form.remove_logo = false;
    } else {
        form.campus = file;
        if (file) form.remove_campus = false;
    }
    if (file) {
        mediaPreviews[slot] = URL.createObjectURL(file);
    }
};

onBeforeUnmount(() => {
    revokeSlotPreview('logo');
    revokeSlotPreview('campus');
});

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    resetFileInputs();
};

const editItem = (item: EducationRow) => {
    resetFileInputs();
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
    form.logo = null;
    form.logo_alt = item.logo_alt ?? '';
    form.remove_logo = false;
    form.campus = null;
    form.campus_alt = item.campus_alt ?? '';
    form.remove_campus = false;
    form.clearErrors();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const submit = () => {
    const options = {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => resetForm(),
    };

    if (editingId.value) {
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(route('control.education.update', { education: editingId.value }), options);
    } else {
        form.post(route('control.education.store'), options);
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

                    <div class="grid grid-cols-1 gap-4 border-t border-rule pt-4 md:grid-cols-2">
                        <div class="space-y-3 rounded-2xl border border-rule bg-paper-muted p-4">
                            <div>
                                <h3 class="text-sm font-semibold text-ink">Institution logo</h3>
                                <p class="text-xs text-ink-muted">Square 1:1 (recommended 512 × 512 px; JPEG, PNG, WebP, or AVIF up to 8 MB).</p>
                            </div>

                            <div
                                v-if="mediaPreviews.logo || editingItem?.logo_url"
                                class="flex items-start gap-3 rounded-xl border border-rule bg-paper p-3"
                            >
                                <img
                                    :src="mediaPreviews.logo || editingItem?.logo_url || ''"
                                    :alt="form.logo_alt || editingItem?.logo_alt || `${form.institution || 'Institution'} logo`"
                                    class="h-16 w-16 shrink-0 rounded-xl border border-rule bg-paper object-contain p-1"
                                />
                                <div class="flex flex-col gap-1.5">
                                    <p class="text-xs text-ink-muted">{{ mediaPreviews.logo ? 'New logo preview' : 'Current logo' }}</p>
                                    <label
                                        v-if="!mediaPreviews.logo && editingItem?.logo_url"
                                        class="inline-flex items-center gap-2 text-xs text-ink"
                                    >
                                        <input v-model="form.remove_logo" type="checkbox" class="h-4 w-4 rounded border-rule accent-primary" />
                                        Remove current logo
                                    </label>
                                </div>
                            </div>

                            <div class="grid gap-2">
                                <Label for="edu_logo">Upload logo image</Label>
                                <input
                                    ref="logoInputRef"
                                    id="edu_logo"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                                    class="text-sm text-ink"
                                    @change="onMediaFileChange('logo', $event)"
                                />
                                <InputError :message="form.errors.logo" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="edu_logo_alt">Logo alt text</Label>
                                <Input id="edu_logo_alt" v-model="form.logo_alt" type="text" placeholder="e.g. University crest" />
                                <InputError :message="form.errors.logo_alt" />
                            </div>
                        </div>

                        <div class="space-y-3 rounded-2xl border border-rule bg-paper-muted p-4">
                            <div>
                                <h3 class="text-sm font-semibold text-ink">Campus image</h3>
                                <p class="text-xs text-ink-muted">Wide 16:10 (recommended 1200 × 750 px; JPEG, PNG, WebP, or AVIF up to 8 MB).</p>
                            </div>

                            <div
                                v-if="mediaPreviews.campus || editingItem?.campus_url"
                                class="flex items-start gap-3 rounded-xl border border-rule bg-paper p-3"
                            >
                                <img
                                    :src="mediaPreviews.campus || editingItem?.campus_url || ''"
                                    :alt="form.campus_alt || editingItem?.campus_alt || `${form.institution || 'Institution'} campus`"
                                    class="aspect-[16/10] w-36 shrink-0 rounded-xl border border-rule object-cover"
                                />
                                <div class="flex flex-col gap-1.5">
                                    <p class="text-xs text-ink-muted">{{ mediaPreviews.campus ? 'New campus preview' : 'Current campus image' }}</p>
                                    <label
                                        v-if="!mediaPreviews.campus && editingItem?.campus_url"
                                        class="inline-flex items-center gap-2 text-xs text-ink"
                                    >
                                        <input v-model="form.remove_campus" type="checkbox" class="h-4 w-4 rounded border-rule accent-primary" />
                                        Remove current campus image
                                    </label>
                                </div>
                            </div>

                            <div class="grid gap-2">
                                <Label for="edu_campus">Upload campus image</Label>
                                <input
                                    ref="campusInputRef"
                                    id="edu_campus"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                                    class="text-sm text-ink"
                                    @change="onMediaFileChange('campus', $event)"
                                />
                                <InputError :message="form.errors.campus" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="edu_campus_alt">Campus image alt text</Label>
                                <Input id="edu_campus_alt" v-model="form.campus_alt" type="text" placeholder="e.g. Main campus courtyard" />
                                <InputError :message="form.errors.campus_alt" />
                            </div>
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
                    <li v-for="item in props.items" :key="item.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-start gap-3">
                            <img
                                v-if="item.logo_url"
                                :src="item.logo_url"
                                :alt="item.logo_alt || `${item.institution} logo`"
                                class="h-12 w-12 shrink-0 rounded-xl border border-rule bg-paper object-contain p-1"
                            />
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-ink">{{ item.qualification }} — {{ item.institution }}</p>
                                <p class="font-mono text-xs text-ink-muted">
                                    {{ item.field || '—' }} · {{ item.started_on || '—' }} to {{ item.ended_on || '—' }} · {{ item.status }} /
                                    {{ item.visibility }}
                                </p>
                            </div>
                            <img
                                v-if="item.campus_url"
                                :src="item.campus_url"
                                :alt="item.campus_alt || `${item.institution} campus`"
                                class="hidden aspect-[16/10] w-20 shrink-0 rounded-xl border border-rule object-cover sm:block"
                            />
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
