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

interface AchievementRow {
    id: number;
    title: string;
    awarded_by: string | null;
    achieved_on: string | null;
    description: string | null;
    status: string;
    visibility: string;
    published_at: string | null;
    sort_order: number;
}

const props = defineProps<{
    hasProfile: boolean;
    items: AchievementRow[];
    canPublish: boolean;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Achievements', href: '/control/career/achievements' },
];

const editingId = ref<number | null>(null);

const form = useForm({
    title: '',
    awarded_by: '',
    achieved_on: '',
    description: '',
    status: 'draft',
    visibility: 'private',
    published_at: '',
    sort_order: 0,
});

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.clearErrors();
};

const editItem = (item: AchievementRow) => {
    editingId.value = item.id;
    form.title = item.title;
    form.awarded_by = item.awarded_by ?? '';
    form.achieved_on = item.achieved_on ?? '';
    form.description = item.description ?? '';
    form.status = item.status;
    form.visibility = item.visibility;
    form.published_at = item.published_at ?? '';
    form.sort_order = item.sort_order;
    form.clearErrors();
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.achievements.update', { achievement: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.achievements.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteItem = (id: number) => {
    router.delete(route('control.achievements.destroy', { achievement: id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Achievements — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Achievements" description="Awards, recognitions, and verified milestones." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">{{ props.status }}</div>

            <div v-if="!props.hasProfile" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create your <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">profile</Link> first.
            </div>

            <template v-else>
                <form @submit.prevent="submit" class="space-y-4 rounded-2xl border border-rule bg-paper shadow-xs p-5">
                    <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit achievement' : 'Add achievement' }}</h2>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2 md:col-span-2">
                            <Label for="ach_title">Title</Label>
                            <Input id="ach_title" v-model="form.title" type="text" required />
                            <InputError :message="form.errors.title" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="ach_by">Awarded by</Label>
                            <Input id="ach_by" v-model="form.awarded_by" type="text" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="ach_date">Date</Label>
                            <Input id="ach_date" v-model="form.achieved_on" type="date" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="ach_desc">Description</Label>
                        <textarea
                            id="ach_desc"
                            v-model="form.description"
                            rows="3"
                            class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                        />
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-rule pt-4 sm:grid-cols-3">
                        <div class="grid gap-2">
                            <Label for="ach_status">Status</Label>
                            <select
                                id="ach_status"
                                v-model="form.status"
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="draft">Draft</option>
                                <option v-if="props.canPublish" value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="ach_vis">Visibility</Label>
                            <select
                                id="ach_vis"
                                v-model="form.visibility"
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="private">Private</option>
                                <option value="unlisted">Unlisted</option>
                                <option value="public">Public</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="ach_sort">Sort order</Label>
                            <Input id="ach_sort" v-model.number="form.sort_order" type="number" min="0" />
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Button type="submit" :disabled="form.processing">{{ editingId ? 'Update' : 'Save' }}</Button>
                        <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                    </div>
                </form>

                <div v-if="props.items.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    No achievements added yet.
                </div>

                <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                    <li v-for="item in props.items" :key="item.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ item.title }}</p>
                            <p class="font-mono text-xs text-ink-muted">
                                {{ item.awarded_by || '—' }} · {{ item.achieved_on || '—' }} · {{ item.status }} / {{ item.visibility }}
                            </p>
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
