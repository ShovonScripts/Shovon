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
import { computed, onMounted, ref } from 'vue';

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

const formRef = ref<HTMLFormElement | null>(null);
const editingId = ref<number | null>(null);
const editingPublishedSlug = ref<string | null>(null);
const linkingSkillId = ref<number | null>(null);
const evidenceFilterType = ref<string>('');
const evidenceSearch = ref<string>('');
const selectedTargetKey = ref<string>('');

const searchQuery = ref('');
const filterStatus = ref('all');
const onlyMissingEvidence = ref(false);

const confirmState = ref<{
    title: string;
    description: string;
    action: () => void;
} | null>(null);

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('missing_evidence') === '1') {
        onlyMissingEvidence.value = true;
    }
    const initialStatus = params.get('status');
    if (initialStatus && ['draft', 'published', 'archived'].includes(initialStatus)) {
        filterStatus.value = initialStatus;
    }
});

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

useUnsavedChanges(() => form.isDirty);

const evidenceForm = useForm({
    evidenceable_type: '',
    evidenceable_id: 0,
    note: '',
});

const publishedSlugWarning = computed(() =>
    Boolean(editingId.value && editingPublishedSlug.value && form.slug && form.slug !== editingPublishedSlug.value),
);

const filteredSkills = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return props.skills.filter((skill) => {
        if (onlyMissingEvidence.value && !skill.missing_evidence_warning) {
            return false;
        }
        if (filterStatus.value !== 'all' && skill.status !== filterStatus.value) {
            return false;
        }
        if (!q) return true;
        return (
            skill.name.toLowerCase().includes(q) ||
            (skill.category_name ?? '').toLowerCase().includes(q) ||
            skill.tool_names.some((t) => t.toLowerCase().includes(q))
        );
    });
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
    editingPublishedSlug.value = null;
    form.reset();
    form.skill_category_id = props.categories[0]?.id ?? '';
    form.clearErrors();
};

const editSkill = (skill: SkillRow) => {
    editingId.value = skill.id;
    editingPublishedSlug.value = skill.status === 'published' && skill.visibility === 'public' ? skill.slug : null;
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
    formRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const submit = () => {
    const transformPayload = (data: typeof form) => ({
        skill_category_id: data.skill_category_id,
        name: data.name,
        slug: data.slug,
        level: data.level === '' ? null : Number(data.level),
        started_on: data.started_on,
        description: data.description,
        is_featured: data.is_featured,
        status: data.status,
        visibility: data.visibility,
        published_at: data.published_at,
        sort_order: data.sort_order,
        tool_ids: data.tool_ids,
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

const askDeleteSkill = (skill: SkillRow) => {
    confirmState.value = {
        title: 'Delete skill',
        description: `Move "${skill.name}" to trash?`,
        action: () => {
            router.delete(route('control.skills.destroy', { skill: skill.id }), {
                preserveScroll: true,
                onSuccess: () => {
                    if (editingId.value === skill.id) resetForm();
                },
            });
        },
    };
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

const askUnlinkEvidence = (skill: SkillRow, ev: EvidenceRow) => {
    confirmState.value = {
        title: 'Unlink evidence',
        description: `Unlink "${ev.title}" from "${skill.name}"?`,
        action: () => {
            router.delete(route('control.skills.evidences.destroy', { skill: skill.id, evidence: ev.id }), { preserveScroll: true });
        },
    };
};

const runConfirmed = () => {
    const fn = confirmState.value?.action;
    confirmState.value = null;
    fn?.();
};
</script>

<template>
    <Head title="Skills — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Skills" description="Manage capabilities, honest proficiency levels, tools, and linked evidence." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <div v-if="props.categories.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create a
                <Link href="/control/capabilities/categories" class="font-medium text-accent-hover underline underline-offset-4">skill category</Link>
                first.
            </div>

            <template v-else>
                <form ref="formRef" @submit.prevent="submit" class="space-y-4 rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit skill' : 'Add skill' }}</h2>
                        <Button v-if="editingId" type="button" variant="ghost" size="sm" @click="resetForm">New skill</Button>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="skill_cat">Category</Label>
                            <Select id="skill_cat" v-model="form.skill_category_id" required>
                                <option v-for="cat in props.categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </Select>
                            <InputError :message="form.errors.skill_category_id" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="skill_name">Name</Label>
                            <Input id="skill_name" v-model="form.name" type="text" required />
                            <InputError :message="form.errors.name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="skill_slug">Slug (optional)</Label>
                            <Input id="skill_slug" v-model="form.slug" type="text" placeholder="auto-generated" />
                            <p v-if="publishedSlugWarning" class="text-xs font-medium text-destructive">
                                Changing a published slug may break inbound links; configure a redirect if needed.
                            </p>
                            <InputError :message="form.errors.slug" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="skill_start">Started on (for duration)</Label>
                            <Input id="skill_start" v-model="form.started_on" type="date" />
                        </div>

                        <div class="grid gap-2 md:col-span-2">
                            <Label for="skill_level">Level (optional — leave blank if unproven)</Label>
                            <Select id="skill_level" v-model="form.level">
                                <option value="">No level set</option>
                                <option v-for="opt in props.levelOptions" :key="opt.value" :value="opt.value">
                                    {{ opt.value }} — {{ opt.label }} ({{ opt.definition }})
                                </option>
                            </Select>
                            <InputError :message="form.errors.level" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="skill_desc">Description</Label>
                        <Textarea id="skill_desc" v-model="form.description" rows="2" />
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

                    <div class="grid grid-cols-1 gap-4 border-t border-rule pt-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="grid gap-2">
                            <Label for="skill_status">Status</Label>
                            <Select id="skill_status" v-model="form.status">
                                <option value="draft">Draft</option>
                                <option v-if="props.canPublish" value="published">Published</option>
                                <option value="archived">Archived</option>
                            </Select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="skill_vis">Visibility</Label>
                            <Select id="skill_vis" v-model="form.visibility">
                                <option value="private">Private</option>
                                <option value="unlisted">Unlisted</option>
                                <option value="public">Public</option>
                            </Select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="skill_published_at">Publish date</Label>
                            <Input id="skill_published_at" v-model="form.published_at" type="datetime-local" />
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

                <!-- Search & Filters -->
                <div v-if="props.skills.length > 0" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <div class="relative flex-1">
                        <Search class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-ink-muted" />
                        <Input v-model="searchQuery" type="search" placeholder="Search skills, categories, or tools..." class="pl-10" />
                    </div>
                    <Select v-model="filterStatus" aria-label="Filter by status" class="sm:w-40">
                        <option value="all">All statuses</option>
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="archived">Archived</option>
                    </Select>
                    <label class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper px-4 py-2 text-xs font-medium text-ink">
                        <input v-model="onlyMissingEvidence" type="checkbox" class="h-4 w-4 rounded border-rule accent-primary" />
                        Missing evidence
                    </label>
                </div>

                <div v-if="filteredSkills.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    {{ props.skills.length === 0 ? 'No skills added yet.' : 'No skills match the current filter.' }}
                </div>

                <div v-else class="space-y-4">
                    <article v-for="skill in filteredSkills" :key="skill.id" class="space-y-3 rounded-2xl border border-rule bg-paper p-5 shadow-xs">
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
                                <Button variant="outline" size="sm" as-child>
                                    <a :href="`/control/preview/skill/${skill.id}`" target="_blank" rel="noopener noreferrer">Preview</a>
                                </Button>
                                <Button type="button" variant="secondary" size="sm" @click="openEvidencePicker(skill.id)">
                                    {{ linkingSkillId === skill.id ? 'Close picker' : 'Link evidence' }}
                                </Button>
                                <Button type="button" variant="outline" size="sm" @click="editSkill(skill)">Edit</Button>
                                <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="askDeleteSkill(skill)">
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
                                            :class="
                                                ev.is_public
                                                    ? 'border-google-green/40 bg-google-green-soft text-ink'
                                                    : 'border-rule bg-paper-muted text-ink-muted'
                                            "
                                        >
                                            {{ ev.is_public ? 'Public' : 'Not public' }}
                                        </span>
                                        <p v-if="ev.note" class="mt-0.5 text-ink-muted">{{ ev.note }}</p>
                                    </div>
                                    <button
                                        v-if="props.canDelete"
                                        type="button"
                                        class="self-start text-destructive underline underline-offset-4 sm:self-center"
                                        @click="askUnlinkEvidence(skill, ev)"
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
                                <Select v-model="evidenceFilterType" class="text-xs">
                                    <option value="">All types</option>
                                    <option value="project">Projects</option>
                                    <option value="creative_work">Creative works</option>
                                    <option value="article">Articles</option>
                                    <option value="experience">Experiences</option>
                                    <option value="certification">Certifications</option>
                                    <option value="achievement">Achievements</option>
                                </Select>
                                <Input v-model="evidenceSearch" type="search" placeholder="Search evidence..." class="sm:col-span-2" />
                            </div>

                            <Select v-model="selectedTargetKey" required>
                                <option value="">Select an item...</option>
                                <option v-for="t in filteredTargets" :key="`${t.type}:${t.id}`" :value="`${t.type}:${t.id}`">
                                    [{{ t.type_label }}] {{ t.title }}{{ t.is_public ? '' : ' (Not public)' }}
                                </option>
                            </Select>
                            <InputError :message="evidenceForm.errors.evidenceable_id" />

                            <Input v-model="evidenceForm.note" type="text" placeholder="Optional note: what does this prove?" />

                            <Button type="submit" size="sm" :disabled="evidenceForm.processing || !selectedTargetKey">Link</Button>
                        </form>
                    </article>
                </div>
            </template>

            <ConfirmDialog
                :open="confirmState !== null"
                :title="confirmState?.title ?? 'Confirm'"
                :description="confirmState?.description ?? ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmState = null;"
                @confirm="runConfirmed"
            />
        </div>
    </AppLayout>
</template>
