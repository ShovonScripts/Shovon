<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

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

interface EvidenceRow {
    id: number;
    type: string;
    type_label: string;
    title: string;
    note: string | null;
    is_public: boolean;
}

interface EvidenceTarget {
    type: string;
    type_label: string;
    id: number;
    title: string;
    is_public: boolean;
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
    evidences: EvidenceRow[];
    has_public_evidence: boolean;
    missing_evidence_warning: boolean;
}

const props = defineProps<{
    categories: CategoryOption[];
    tools: ToolOption[];
    skills: SkillRow[];
    evidenceTargets: EvidenceTarget[];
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
const linkingSkillId = ref<number | null>(null);
const evidenceFilterType = ref<string>('');
const evidenceSearch = ref<string>('');
const selectedTargetKey = ref<string>('');

const form = useForm({
    skill_category_id: props.categories[0]?.id ?? ('' as string | number),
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

const evidenceForm = useForm({
    evidenceable_type: '',
    evidenceable_id: 0,
    note: '',
});

const filteredTargets = computed(() => {
    const query = evidenceSearch.value.trim().toLowerCase();

    return props.evidenceTargets.filter((target) => {
        if (evidenceFilterType.value && target.type !== evidenceFilterType.value) {
            return false;
        }

        if (query && !target.title.toLowerCase().includes(query)) {
            return false;
        }

        return true;
    });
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

const openEvidencePicker = (skillId: number) => {
    linkingSkillId.value = linkingSkillId.value === skillId ? null : skillId;
    evidenceFilterType.value = '';
    evidenceSearch.value = '';
    selectedTargetKey.value = '';
    evidenceForm.reset();
    evidenceForm.clearErrors();
};

const linkEvidence = (skillId: number) => {
    const [type, idStr] = selectedTargetKey.value.split(':');
    evidenceForm.evidenceable_type = type || '';
    evidenceForm.evidenceable_id = Number(idStr || 0);

    evidenceForm.post(route('control.skills.evidences.store', { skill: skillId }), {
        preserveScroll: true,
        onSuccess: () => {
            evidenceForm.reset();
            selectedTargetKey.value = '';
            linkingSkillId.value = null;
        },
    });
};

const unlinkEvidence = (skillId: number, evidenceId: number) => {
    router.delete(route('control.skills.evidences.destroy', { skill: skillId, evidence: evidenceId }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Skills — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Skills" description="Manage capabilities, honest proficiency levels, tools, and linked evidence." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">{{ props.status }}</div>

            <div v-if="props.categories.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create a
                <Link href="/control/capabilities/categories" class="font-medium text-accent-hover underline underline-offset-4">skill category</Link>
                first.
            </div>

            <template v-else>
                <form @submit.prevent="submit" class="space-y-4 rounded-2xl border border-rule bg-paper shadow-xs p-5">
                    <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit skill' : 'Add skill' }}</h2>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="skill_cat">Category</Label>
                            <select
                                id="skill_cat"
                                v-model="form.skill_category_id"
                                required
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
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
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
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
                            class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                        />
                    </div>

                    <div v-if="props.tools.length > 0" class="space-y-2 border-t border-rule pt-4">
                        <p class="text-xs font-semibold tracking-wider text-ink-muted uppercase">Tools</p>
                        <div class="flex flex-wrap gap-3">
                            <label v-for="tool in props.tools" :key="tool.id" class="inline-flex items-center gap-2 text-sm text-ink">
                                <input v-model="form.tool_ids" type="checkbox" :value="tool.id" class="h-4 w-4 rounded border-rule accent-primary" />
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
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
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
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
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
                        <input v-model="form.is_featured" type="checkbox" class="h-4 w-4 rounded border-rule accent-primary" />
                        Featured skill
                    </label>

                    <div class="flex flex-wrap gap-2">
                        <Button type="submit" :disabled="form.processing">{{ editingId ? 'Update' : 'Save' }}</Button>
                        <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                    </div>
                </form>

                <div v-if="props.skills.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">No skills added yet.</div>

                <div v-else class="space-y-4">
                    <article v-for="skill in props.skills" :key="skill.id" class="space-y-3 rounded-2xl border border-rule bg-paper shadow-xs p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="font-semibold text-ink">
                                    {{ skill.name }}
                                    <span
                                        v-if="skill.is_featured"
                                        class="ml-2 inline-block rounded-full border border-accent-hover/30 bg-accent-soft px-2 py-0.5 font-mono text-[10px] font-semibold text-accent-hover uppercase"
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
                                <p
                                    v-if="skill.missing_evidence_warning"
                                    class="mt-2 rounded-xl border border-destructive/40 bg-google-red-soft px-3 py-1.5 text-xs text-destructive"
                                >
                                    Featured public skill has no public evidence — hidden from homepage until proven.
                                </p>
                            </div>
                            <div class="flex shrink-0 flex-wrap gap-2">
                                <Button type="button" variant="secondary" size="sm" @click="openEvidencePicker(skill.id)">
                                    {{ linkingSkillId === skill.id ? 'Close picker' : 'Link evidence' }}
                                </Button>
                                <Button type="button" variant="outline" size="sm" @click="editSkill(skill)">Edit</Button>
                                <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="deleteSkill(skill.id)">
                                    Delete
                                </Button>
                            </div>
                        </div>

                        <!-- Linked Evidence -->
                        <div v-if="skill.evidences.length > 0" class="border-t border-rule pt-3">
                            <p class="text-xs font-semibold tracking-wider text-ink-muted uppercase">Evidence ({{ skill.evidences.length }})</p>
                            <ul class="mt-2 divide-y divide-rule border border-rule">
                                <li
                                    v-for="ev in skill.evidences"
                                    :key="ev.id"
                                    class="flex flex-col gap-2 px-3 py-2 text-xs sm:flex-row sm:items-center sm:justify-between"
                                >
                                    <div>
                                        <span class="font-mono font-semibold text-ink uppercase">{{ ev.type_label }}</span>
                                        <span class="mx-1.5 text-ink-muted">·</span>
                                        <span class="text-ink">{{ ev.title }}</span>
                                        <span
                                            class="ml-2 inline-block rounded-full border px-2.5 py-0.5 font-mono text-[10px] uppercase"
                                            :class="ev.is_public ? 'border-google-green/40 bg-google-green-soft text-ink' : 'border-rule bg-paper-muted text-ink-muted'"
                                        >
                                            {{ ev.is_public ? 'Public' : 'Not public' }}
                                        </span>
                                        <p v-if="ev.note" class="mt-0.5 text-ink-muted">{{ ev.note }}</p>
                                    </div>
                                    <button
                                        v-if="props.canDelete"
                                        type="button"
                                        class="self-start text-destructive underline underline-offset-4 sm:self-center"
                                        @click="unlinkEvidence(skill.id, ev.id)"
                                    >
                                        Remove
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <!-- Evidence Picker -->
                        <form
                            v-if="linkingSkillId === skill.id"
                            @submit.prevent="linkEvidence(skill.id)"
                            class="space-y-3 rounded-2xl border border-rule bg-paper-muted p-4"
                        >
                            <p class="text-xs font-semibold tracking-wider text-ink uppercase">Attach evidence</p>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <select
                                    v-model="evidenceFilterType"
                                    class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-xs text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option value="">All types</option>
                                    <option value="project">Projects</option>
                                    <option value="experience">Experiences</option>
                                    <option value="certification">Certifications</option>
                                    <option value="achievement">Achievements</option>
                                </select>
                                <Input v-model="evidenceSearch" type="search" placeholder="Search evidence..." class="sm:col-span-2" />
                            </div>

                            <select
                                v-model="selectedTargetKey"
                                required
                                class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="">Select an item...</option>
                                <option v-for="t in filteredTargets" :key="`${t.type}:${t.id}`" :value="`${t.type}:${t.id}`">
                                    [{{ t.type_label }}] {{ t.title }}{{ t.is_public ? '' : ' (Not public)' }}
                                </option>
                            </select>
                            <InputError :message="evidenceForm.errors.evidenceable_id" />

                            <Input v-model="evidenceForm.note" type="text" placeholder="Optional note: what does this prove?" />

                            <Button type="submit" size="sm" :disabled="evidenceForm.processing || !selectedTargetKey">Link</Button>
                        </form>
                    </article>
                </div>
            </template>
        </div>
    </AppLayout>
</template>
