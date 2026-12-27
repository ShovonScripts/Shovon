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

interface CertificationRow {
    id: number;
    name: string;
    issuer: string;
    issued_on: string | null;
    expires_on: string | null;
    credential_url: string | null;
    status: string;
    visibility: string;
    published_at: string | null;
    sort_order: number;
}

const props = defineProps<{
    hasProfile: boolean;
    items: CertificationRow[];
    canPublish: boolean;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Certifications', href: '/control/career/certifications' },
];

const editingId = ref<number | null>(null);

const form = useForm({
    name: '',
    issuer: '',
    issued_on: '',
    expires_on: '',
    credential_url: '',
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

const editItem = (item: CertificationRow) => {
    editingId.value = item.id;
    form.name = item.name;
    form.issuer = item.issuer;
    form.issued_on = item.issued_on ?? '';
    form.expires_on = item.expires_on ?? '';
    form.credential_url = item.credential_url ?? '';
    form.status = item.status;
    form.visibility = item.visibility;
    form.published_at = item.published_at ?? '';
    form.sort_order = item.sort_order;
    form.clearErrors();
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.certifications.update', { certification: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.certifications.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteItem = (id: number) => {
    router.delete(route('control.certifications.destroy', { certification: id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Certifications — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Certifications" description="Verified certificates, courses, and credentials." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">{{ props.status }}</div>

            <div v-if="!props.hasProfile" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create your <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">profile</Link> first.
            </div>

            <template v-else>
                <form @submit.prevent="submit" class="space-y-4 rounded-2xl border border-rule bg-paper shadow-xs p-5">
                    <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit certification' : 'Add certification' }}</h2>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="cert_name">Name</Label>
                            <Input id="cert_name" v-model="form.name" type="text" required />
                            <InputError :message="form.errors.name" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="cert_issuer">Issuer</Label>
                            <Input id="cert_issuer" v-model="form.issuer" type="text" required />
                            <InputError :message="form.errors.issuer" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="cert_issued">Issued date</Label>
                            <Input id="cert_issued" v-model="form.issued_on" type="date" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="cert_expires">Expiry date</Label>
                            <Input id="cert_expires" v-model="form.expires_on" type="date" />
                            <InputError :message="form.errors.expires_on" />
                        </div>
                        <div class="grid gap-2 md:col-span-2">
                            <Label for="cert_url">Credential URL (optional)</Label>
                            <Input id="cert_url" v-model="form.credential_url" type="url" placeholder="https://..." />
                            <InputError :message="form.errors.credential_url" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-rule pt-4 sm:grid-cols-3">
                        <div class="grid gap-2">
                            <Label for="cert_status">Status</Label>
                            <select
                                id="cert_status"
                                v-model="form.status"
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="draft">Draft</option>
                                <option v-if="props.canPublish" value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="cert_vis">Visibility</Label>
                            <select
                                id="cert_vis"
                                v-model="form.visibility"
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="private">Private</option>
                                <option value="unlisted">Unlisted</option>
                                <option value="public">Public</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="cert_sort">Sort order</Label>
                            <Input id="cert_sort" v-model.number="form.sort_order" type="number" min="0" />
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Button type="submit" :disabled="form.processing">{{ editingId ? 'Update' : 'Save' }}</Button>
                        <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                    </div>
                </form>

                <div v-if="props.items.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    No certifications added yet.
                </div>

                <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                    <li v-for="item in props.items" :key="item.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">{{ item.name }}</p>
                            <p class="font-mono text-xs text-ink-muted">
                                {{ item.issuer }} · {{ item.issued_on || '—' }} · {{ item.status }} / {{ item.visibility }}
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
