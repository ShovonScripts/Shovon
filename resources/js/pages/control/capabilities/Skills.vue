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

interface CategoryOption {
    id: number;
    name: string;
    is_lead: boolean;
}

interface ToolOption {
    id: number;
    name: string;
}

interface LevelOption {
    value: number;
    label: string;
    definition: string;
}

interface SkillRow {
    id: number;
    skill_category_id: number;
    category_name: string | null;
    name: string;
    slug: string;
    level: number | null;
    level_label: string | null;
    started_on: string | null;
    duration_label: string | null;
    description: string | null;
    is_featured: boolean;
    status: string;
    visibility: string;
    published_at: string | null;
    sort_order: number;
    tool_ids: number[];
    tool_names: string[];
}

const props = defineProps<{
    categories: CategoryOption[];
    tools: ToolOption[];
    skills: SkillRow[];
    levelOptions: LevelOption[];
    canPublish: boolean;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Skills', href: '/control/capabilities/skills' },
];

const editingId = ref<number | null>(null);

const form = useForm({
    skill_category_id: props.categories[0]?.id ?? '',
    name: '',
    slug: '',
    level: '' as string | number,
    started_on: '',
    description: '',
    is_featured: false as boolean,
    status: 'draft',
    visibility: 'private',
    published_at: '',
    sort_order: 0,
    tool_ids: [] as number[],
});

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.skill_category_id = props.categories[0]?.id ?? '';
    form.clearErrors();
};

const editSkill = (skill: SkillRow) => {
    editingId.value = skill.id;
    form.skill_category_id = skill.skill_category_id;
    form.name = skill.name;
    form.slug = skill.slug;
    form.level = skill.level ?? '';
    form.started_on = skill.started_on ?? '';
    form.description = skill.description ?? '';
    form.is_featured = skill.is_featured;
    form.status = skill.status;
    form.visibility = skill.visibility;
    form.published_at = skill.published_at ?? '';
    form.sort_order = skill.sort_order;
    form.tool_ids = [...skill.tool_ids];
    form.clearErrors();
};

const submit = () => {
    const transformPayload = (data: {
        skill_category_id: number | string;
        name: string;
        slug: string;
        level: string | number;
        started_on: string;
        description: string;
        is_featured: boolean;
        status: string;
        visibility: string;
        published_at: string;
        sort_order: number;
        tool_ids: number[];
    }) => ({
        ...data,
        level: data.level === '' ? null : Number(data.level),
    });

    if (editingId.value) {
        form.transform(transformPayload).put(route('control.skills.update', { skill: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.transform(transformPayload).post(route('control.skills.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteSkill = (id: number) => {
    router.delete(route('control.skills.destroy', { skill: id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Skills — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Skills" description="Manage capabilities, honest proficiency levels, start dates, and linked tools." />

            <div v-if="props.status" class="border border-rule bg-paper-muted p-3 text-sm text-ink">{{ props.status }}</div>

            <div v-if="props.categories.length === 0" class="border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create a
                <Link href="/control/capabilities/categories" class="font-medium text-accent underline underline-offset-4">skill category</Link>
                first.
            </div>

            <template v-else>
                <form @submit.prevent="submit" class="space-y-4 border border-rule bg-paper p-5">
                    <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit skill' : 'Add skill' }}</h2>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="skill_cat">Category</Label>
                            <select
                                id="skill_cat"
                                v-model="form.skill_category_id"
                                required
                                class="h-10 rounded-[2px] border border-rule bg-paper px-3 text-sm text-ink focus:border-ink focus:outline-none"
                            >
                                <option v-for="cat in props.categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <InputError :message="form.errors.skill_category_id" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="skill_name">Name</Label>
                            <Input id="skill_name" v-model="form.name" type="text" required />
                            <InputError :message="form.errors.name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="skill_level">Level (optional — leave blank if unproven)</Label>
                            <select
                                id="skill_level"
                                v-model="form.level"
                                class="h-10 rounded-[2px] border border-rule bg-paper px-3 text-sm text-ink focus:border-ink focus:outline-none"
                            >
                                <option value="">No level set</option>
                                <option v-for="opt in props.levelOptions" :key="opt.value" :value="opt.value">
                                    {{ opt.value }} — {{ opt.label }} ({{ opt.definition }})
                                </option>
                            </select>
                            <InputError :message="form.errors.level" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="skill_start">Started on (for duration)</Label>
                            <Input id="skill_start" v-model="form.started_on" type="date" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="skill_desc">Description</Label>
                        <textarea
                            id="skill_desc"
                            v-model="form.description"
                            rows="2"
                            class="w-full rounded-[2px] border border-rule bg-paper px-3 py-2 text-sm text-ink focus:border-ink focus:outline-none"
                        />
                    </div>

                    <div v-if="props.tools.length > 0" class="space-y-2 border-t border-rule pt-4">
                        <p class="text-xs font-semibold tracking-wider text-ink-muted uppercase">Tools</p>
                        <div class="flex flex-wrap gap-3">
                            <label v-for="tool in props.tools" :key="tool.id" class="inline-flex items-center gap-2 text-sm text-ink">
                                <input v-model="form.tool_ids" type="checkbox" :value="tool.id" class="rounded-[2px] border-rule" />
                                {{ tool.name }}
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-rule pt-4 sm:grid-cols-3">
                        <div class="grid gap-2">
                            <Label for="skill_status">Status</Label>
                            <select
                                id="skill_status"
                                v-model="form.status"
                                class="h-10 rounded-[2px] border border-rule bg-paper px-3 text-sm text-ink focus:border-ink focus:outline-none"
                            >
                                <option value="draft">Draft</option>
                                <option v-if="props.canPublish" value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="skill_vis">Visibility</Label>
                            <select
                                id="skill_vis"
                                v-model="form.visibility"
                                class="h-10 rounded-[2px] border border-rule bg-paper px-3 text-sm text-ink focus:border-ink focus:outline-none"
                            >
                                <option value="private">Private</option>
                                <option value="unlisted">Unlisted</option>
                                <option value="public">Public</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="skill_sort">Sort order</Label>
                            <Input id="skill_sort" v-model.number="form.sort_order" type="number" min="0" />
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-ink">
                        <input v-model="form.is_featured" type="checkbox" class="rounded-[2px] border-rule" />
                        Featured skill
                    </label>

                    <div class="flex flex-wrap gap-2">
                        <Button type="submit" :disabled="form.processing">{{ editingId ? 'Update' : 'Save' }}</Button>
                        <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                    </div>
                </form>

                <div v-if="props.skills.length === 0" class="border border-rule bg-paper-muted p-6 text-sm text-ink-muted">No skills added yet.</div>

                <ul v-else class="divide-y divide-rule border border-rule bg-paper">
                    <li v-for="skill in props.skills" :key="skill.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">
                                {{ skill.name }}
                                <span
                                    v-if="skill.is_featured"
                                    class="ml-2 inline-block border border-accent px-1.5 py-0.5 font-mono text-[10px] font-semibold text-accent uppercase"
                                >
                                    Featured
                                </span>
                            </p>
                            <p class="font-mono text-xs text-ink-muted">
                                {{ skill.category_name }} · {{ skill.level_label || 'No level' }}
                                <span v-if="skill.duration_label"> · {{ skill.duration_label }}</span>
                                · {{ skill.status }} / {{ skill.visibility }}
                            </p>
                            <p v-if="skill.tool_names.length > 0" class="mt-1 text-xs text-ink-muted">Tools: {{ skill.tool_names.join(', ') }}</p>
                        </div>
                        <div class="flex shrink-0 gap-2">
                            <Button type="button" variant="outline" size="sm" @click="editSkill(skill)">Edit</Button>
                            <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="deleteSkill(skill.id)">
                                Delete
                            </Button>
                        </div>
                    </li>
                </ul>
            </template>
        </div>
    </AppLayout>
</template>
