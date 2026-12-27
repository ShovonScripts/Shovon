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

interface ToolRow {
    id: number;
    name: string;
    slug: string;
    url: string | null;
    skills_count: number;
}

const props = defineProps<{
    tools: ToolRow[];
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Tools', href: '/control/capabilities/tools' },
];

const formRef = ref<HTMLFormElement | null>(null);
const editingId = ref<number | null>(null);
const confirmTarget = ref<ToolRow | null>(null);

const form = useForm({
    name: '',
    slug: '',
    url: '',
});

useUnsavedChanges(() => form.isDirty);

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.clearErrors();
};

const editTool = (tool: ToolRow) => {
    editingId.value = tool.id;
    form.name = tool.name;
    form.slug = tool.slug;
    form.url = tool.url ?? '';
    form.clearErrors();
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const submit = () => {
    if (editingId.value) {
        form.put(route('control.tools.update', { tool: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post(route('control.tools.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const confirmDelete = () => {
    if (!confirmTarget.value) return;
    const id = confirmTarget.value.id;
    confirmTarget.value = null;
    router.delete(route('control.tools.destroy', { tool: id }), {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === id) resetForm();
        },
    });
};
</script>

<template>
    <Head title="Tools — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Tools" description="Frameworks, software, and platforms attached to skills and projects." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <form
                ref="formRef"
                @submit.prevent="submit"
                class="grid grid-cols-1 gap-4 rounded-2xl border border-rule bg-paper p-5 shadow-xs md:grid-cols-12 md:items-end"
            >
                <div class="grid gap-2 md:col-span-3">
                    <Label for="tool_name">Name</Label>
                    <Input id="tool_name" v-model="form.name" type="text" required />
                    <InputError :message="form.errors.name" />
                </div>
                <div class="grid gap-2 md:col-span-3">
                    <Label for="tool_slug">Slug (optional)</Label>
                    <Input id="tool_slug" v-model="form.slug" type="text" placeholder="auto-generated" />
                    <InputError :message="form.errors.slug" />
                </div>
                <div class="grid gap-2 md:col-span-3">
                    <Label for="tool_url">URL (optional)</Label>
                    <Input id="tool_url" v-model="form.url" type="url" placeholder="https://..." />
                    <InputError :message="form.errors.url" />
                </div>
                <div class="flex gap-2 md:col-span-3">
                    <Button type="submit" class="flex-1" :disabled="form.processing">{{ editingId ? 'Update' : 'Add' }}</Button>
                    <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                </div>
            </form>

            <div v-if="props.tools.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                No tools added yet.
            </div>

            <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                <li v-for="tool in props.tools" :key="tool.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-semibold text-ink">{{ tool.name }}</p>
                        <p class="font-mono text-xs text-ink-muted">
                            {{ tool.slug }} · {{ tool.skills_count }} skills
                            <a
                                v-if="tool.url"
                                :href="tool.url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="ml-2 text-destructive underline underline-offset-4"
                            >
                                Link
                            </a>
                        </p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <Button type="button" variant="outline" size="sm" @click="editTool(tool)">Edit</Button>
                        <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="confirmTarget = tool">Delete</Button>
                    </div>
                </li>
            </ul>

            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete tool"
                :description="confirmTarget ? `Remove '${confirmTarget.name}'?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmDelete"
            />
        </div>
    </AppLayout>
</template>
