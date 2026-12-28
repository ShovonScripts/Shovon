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
import { Search } from 'lucide-vue-next';
import { computed, ref } from 'vue';

type ResponsibilityItem = {
    type: 'responsibility' | 'outcome';
    body: string;
};

interface ExperienceRow {
    id: number;
    organization: string;
    title: string;
    employment_type: string | null;
    industry: string | null;
    location: string | null;
    started_on: string | null;
    ended_on: string | null;
    summary: string | null;
    status: string;
    visibility: string;
    published_at: string | null;
    sort_order: number;
    logo_url: string | null;
    responsibilities: ResponsibilityItem[];
}

const props = defineProps<{
    hasProfile: boolean;
    items: ExperienceRow[];
    canPublish: boolean;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Experience', href: '/control/career/experience' },
];

const formRef = ref<HTMLFormElement | null>(null);
const editingId = ref<number | null>(null);
const confirmTarget = ref<ExperienceRow | null>(null);
const searchQuery = ref('');
const filterStatus = ref('all');

const form = useForm<{
    organization: string;
    title: string;
    employment_type: string;
    industry: string;
    location: string;
    started_on: string;
    ended_on: string;
    summary: string;
    status: string;
    visibility: string;
    published_at: string;
    sort_order: number;
    logo: File | null;
    remove_logo: boolean;
    responsibilities: ResponsibilityItem[];
}>({
    organization: '',
    title: '',
    employment_type: '',
    industry: '',
    location: '',
    started_on: '',
    ended_on: '',
    summary: '',
    status: 'draft',
    visibility: 'private',
    published_at: '',
    sort_order: 0,
    logo: null,
    remove_logo: false,
    responsibilities: [],
});

const logoPreview = ref<string | null>(null);
const logoInputRef = ref<HTMLInputElement | null>(null);

const onLogoChange = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    form.logo = file;
    if (file) {
        form.remove_logo = false;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const clearLogo = () => {
    form.logo = null;
    form.remove_logo = true;
    logoPreview.value = null;
    if (logoInputRef.value) logoInputRef.value.value = '';
};

useUnsavedChanges(() => form.isDirty);

const filteredItems = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return props.items.filter((item) => {
        if (filterStatus.value !== 'all' && item.status !== filterStatus.value) return false;
        if (!q) return true;
        return item.title.toLowerCase().includes(q) || item.organization.toLowerCase().includes(q);
    });
});

const resetForm = () => {
    editingId.value = null;
    logoPreview.value = null;
    if (logoInputRef.value) logoInputRef.value.value = '';
    form.reset();
    form.clearErrors();
};

const addResponsibility = (type: 'responsibility' | 'outcome') => {
    form.responsibilities.push({ type, body: '' });
};

const removeResponsibility = (index: number) => {
    form.responsibilities.splice(index, 1);
};

const editItem = (item: ExperienceRow) => {
    editingId.value = item.id;
    form.organization = item.organization;
    form.title = item.title;
    form.employment_type = item.employment_type ?? '';
    form.industry = item.industry ?? '';
    form.location = item.location ?? '';
    form.started_on = item.started_on ?? '';
    form.ended_on = item.ended_on ?? '';
    form.summary = item.summary ?? '';
    form.status = item.status;
    form.visibility = item.visibility;
    form.published_at = item.published_at ?? '';
    form.sort_order = item.sort_order;
    form.logo = null;
    form.remove_logo = false;
    logoPreview.value = item.logo_url;
    if (logoInputRef.value) logoInputRef.value.value = '';
    form.responsibilities = item.responsibilities.map((r) => ({ ...r }));
    form.clearErrors();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const submit = () => {
    if (editingId.value) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(
            route('control.experience.update', { experience: editingId.value }),
            {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => resetForm(),
            },
        );
    } else {
        form.transform((data) => data).post(route('control.experience.store'), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const confirmDelete = () => {
    if (!confirmTarget.value) return;
    const id = confirmTarget.value.id;
    confirmTarget.value = null;
    router.delete(route('control.experience.destroy', { experience: id }), {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === id) resetForm();
        },
    });
};
</script>

<template>
    <Head title="Experience — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Experience" description="Work history, responsibilities, and verified outcomes." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <div v-if="!props.hasProfile" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create your
                <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">profile</Link> first.
            </div>

            <template v-else>
                <form ref="formRef" @submit.prevent="submit" class="space-y-4 rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit experience' : 'Add experience' }}</h2>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="exp_org">Organization</Label>
                            <Input id="exp_org" v-model="form.organization" type="text" required />
                            <InputError :message="form.errors.organization" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_title">Job title</Label>
                            <Input id="exp_title" v-model="form.title" type="text" required />
                            <InputError :message="form.errors.title" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_type">Employment type</Label>
                            <Input id="exp_type" v-model="form.employment_type" type="text" placeholder="Full-time" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_industry">Industry</Label>
                            <Input id="exp_industry" v-model="form.industry" type="text" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_location">Location</Label>
                            <Input id="exp_location" v-model="form.location" type="text" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_sort">Sort order</Label>
                            <Input id="exp_sort" v-model.number="form.sort_order" type="number" min="0" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_start">Start date</Label>
                            <Input id="exp_start" v-model="form.started_on" type="date" required />
                            <InputError :message="form.errors.started_on" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_end">End date (blank = current)</Label>
                            <Input id="exp_end" v-model="form.ended_on" type="date" />
                            <InputError :message="form.errors.ended_on" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="exp_summary">Summary</Label>
                        <Textarea id="exp_summary" v-model="form.summary" rows="3" />
                        <InputError :message="form.errors.summary" />
                    </div>

                    <div class="space-y-2 rounded-2xl border border-rule bg-paper-muted/50 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <Label for="exp_logo">Company logo (optional)</Label>
                                <p class="text-xs text-ink-muted">Recommended: 256 × 256 px square PNG, WebP, or JPG (max 2 MB).</p>
                            </div>
                            <button
                                v-if="logoPreview"
                                type="button"
                                class="text-xs font-medium text-destructive hover:underline"
                                @click="clearLogo"
                            >
                                Remove
                            </button>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-rule bg-paper p-1.5">
                                <img v-if="logoPreview" :src="logoPreview" alt="Company logo preview" class="h-full w-full rounded-lg object-contain" />
                                <span v-else class="text-[10px] text-ink-muted">No logo</span>
                            </div>
                            <input
                                ref="logoInputRef"
                                id="exp_logo"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                                class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-full file:border file:border-rule file:bg-paper file:px-4 file:py-1.5 file:text-xs file:font-medium file:text-ink hover:file:bg-surface-tonal"
                                @change="onLogoChange"
                            />
                        </div>
                        <InputError :message="form.errors.logo" />
                    </div>

                    <div class="space-y-2 border-t border-rule pt-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-semibold tracking-wider text-ink-muted uppercase">Responsibilities &amp; outcomes</p>
                            <div class="flex gap-2">
                                <Button type="button" variant="outline" size="sm" @click="addResponsibility('responsibility')"
                                    >+ Responsibility</Button
                                >
                                <Button type="button" variant="outline" size="sm" @click="addResponsibility('outcome')">+ Outcome</Button>
                            </div>
                        </div>
                        <div v-for="(row, index) in form.responsibilities" :key="index" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <select
                                v-model="row.type"
                                class="rounded-xl border border-rule bg-paper px-3 py-2 text-xs text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="responsibility">Responsibility</option>
                                <option value="outcome">Outcome</option>
                            </select>
                            <Input v-model="row.body" type="text" class="flex-1" placeholder="Describe verified work or outcome" />
                            <Button type="button" variant="outline" size="sm" @click="removeResponsibility(index)">Remove</Button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-rule pt-4 sm:grid-cols-3">
                        <div class="grid gap-2">
                            <Label for="exp_status">Status</Label>
                            <select
                                id="exp_status"
                                v-model="form.status"
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="draft">Draft</option>
                                <option v-if="props.canPublish" value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_visibility">Visibility</Label>
                            <select
                                id="exp_visibility"
                                v-model="form.visibility"
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="private">Private</option>
                                <option value="unlisted">Unlisted</option>
                                <option value="public">Public</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="exp_published_at">Publish date (optional)</Label>
                            <Input id="exp_published_at" v-model="form.published_at" type="datetime-local" />
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Button type="submit" :disabled="form.processing">{{ editingId ? 'Update' : 'Save' }}</Button>
                        <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                    </div>
                </form>

                <div v-if="props.items.length > 0" class="flex flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <Search class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-ink-muted" />
                        <Input v-model="searchQuery" type="search" placeholder="Search experience..." class="pl-10" />
                    </div>
                    <Select v-model="filterStatus" aria-label="Filter by status" class="sm:w-40">
                        <option value="all">All statuses</option>
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="archived">Archived</option>
                    </Select>
                </div>

                <div v-if="filteredItems.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    {{ props.items.length === 0 ? 'No experience entries added yet.' : 'No experience entries match the current filter.' }}
                </div>

                <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                    <li v-for="item in filteredItems" :key="item.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ item.title }} — {{ item.organization }}</p>
                            <p class="font-mono text-xs text-ink-muted">
                                {{ item.started_on }} — {{ item.ended_on || 'Current' }} · {{ item.status }} / {{ item.visibility }}
                            </p>
                            <p v-if="item.summary" class="mt-2 text-sm text-ink-muted">{{ item.summary }}</p>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-2">
                            <Button variant="outline" size="sm" as-child>
                                <a :href="`/control/preview/experience/${item.id}`" target="_blank" rel="noopener noreferrer">Preview</a>
                            </Button>
                            <Button type="button" variant="outline" size="sm" @click="editItem(item)">Edit</Button>
                            <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="confirmTarget = item">Delete</Button>
                        </div>
                    </li>
                </ul>
            </template>

            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete experience"
                :description="confirmTarget ? `Move '${confirmTarget.title} — ${confirmTarget.organization}' to trash?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDelete"
            />
        </div>
    </AppLayout>
</template>
