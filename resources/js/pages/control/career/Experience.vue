<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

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

const editingId = ref<number | null>(null);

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
    responsibilities: [],
});

const resetForm = () => {
    editingId.value = null;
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
    form.responsibilities = item.responsibilities.map((r) => ({ ...r }));
    form.clearErrors();
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.experience.update', { experience: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.experience.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteItem = (id: number) => {
    router.delete(route('control.experience.destroy', { experience: id }), {
        preserveScroll: true,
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
                Create your <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">profile</Link> first.
            </div>

            <template v-else>
                <form @submit.prevent="submit" class="space-y-4 rounded-2xl border border-rule bg-paper shadow-xs p-5">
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
                        <textarea
                            id="exp_summary"
                            v-model="form.summary"
                            rows="3"
                            class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                        />
                        <InputError :message="form.errors.summary" />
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

                <div v-if="props.items.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    No experience entries added yet.
                </div>

                <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                    <li v-for="item in props.items" :key="item.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ item.title }} — {{ item.organization }}</p>
                            <p class="font-mono text-xs text-ink-muted">
                                {{ item.started_on }} — {{ item.ended_on || 'Current' }} · {{ item.status }} / {{ item.visibility }}
                            </p>
                            <p v-if="item.summary" class="mt-2 text-sm text-ink-muted">{{ item.summary }}</p>
                        </div>
                        <div class="flex shrink-0 gap-2">
                            <Button type="button" variant="outline" size="sm" @click="editItem(item)">Edit</Button>
                            <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="deleteItem(item.id)">Delete</Button>
                        </div>
                    </li>
                </ul>
            </template>
        </div>
    </AppLayout>
</template>
