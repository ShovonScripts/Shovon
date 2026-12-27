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

interface Option {
    id: number;
    name: string;
}

interface ExperienceOption {
    id: number;
    label: string;
}

interface PermissionOption {
    value: string;
    label: string;
    allows_publishing: boolean;
}

interface GalleryItem {
    id: number;
    url: string;
    alt: string;
    file_name: string;
}

interface ProjectRow {
    id: number;
    project_category_id: number;
    category_name: string | null;
    experience_id: number | null;
    title: string;
    slug: string;
    outcome_line: string | null;
    role: string | null;
    problem: string | null;
    constraints: string | null;
    approach: string | null;
    contribution: string | null;
    result: string | null;
    retrospective: string | null;
    started_on: string | null;
    ended_on: string | null;
    state: string;
    live_url: string | null;
    repo_url: string | null;
    permission_status: string;
    permission_label: string;
    is_featured: boolean;
    status: string;
    visibility: string;
    published_at: string | null;
    sort_order: number;
    tool_ids: number[];
    tool_names: string[];
    gallery: GalleryItem[];
}

const props = defineProps<{
    hasProfile: boolean;
    categories: Option[];
    experiences: ExperienceOption[];
    tools: Option[];
    projects: ProjectRow[];
    permissionOptions: PermissionOption[];
    canPublish: boolean;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Projects', href: '/control/work/projects' },
];

const editingId = ref<number | null>(null);

const form = useForm({
    project_category_id: props.categories[0]?.id ?? ('' as string | number),
    experience_id: '' as string | number,
    title: '',
    slug: '',
    outcome_line: '',
    role: '',
    problem: '',
    constraints: '',
    approach: '',
    contribution: '',
    result: '',
    retrospective: '',
    started_on: '',
    ended_on: '',
    state: 'live',
    live_url: '',
    repo_url: '',
    permission_status: 'pending',
    is_featured: false as boolean,
    status: 'draft',
    visibility: 'private',
    published_at: '',
    sort_order: 0,
    tool_ids: [] as number[],
});

const galleryForm = useForm<{
    image: File | null;
    alt: string;
}>({
    image: null,
    alt: '',
});

const permissionAllowsPublishing = computed(() => {
    const found = props.permissionOptions.find((o) => o.value === form.permission_status);
    return found?.allows_publishing ?? false;
});

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.project_category_id = props.categories[0]?.id ?? '';
    form.clearErrors();
};

const editProject = (project: ProjectRow) => {
    editingId.value = project.id;
    form.project_category_id = project.project_category_id;
    form.experience_id = project.experience_id ?? '';
    form.title = project.title;
    form.slug = project.slug;
    form.outcome_line = project.outcome_line ?? '';
    form.role = project.role ?? '';
    form.problem = project.problem ?? '';
    form.constraints = project.constraints ?? '';
    form.approach = project.approach ?? '';
    form.contribution = project.contribution ?? '';
    form.result = project.result ?? '';
    form.retrospective = project.retrospective ?? '';
    form.started_on = project.started_on ?? '';
    form.ended_on = project.ended_on ?? '';
    form.state = project.state;
    form.live_url = project.live_url ?? '';
    form.repo_url = project.repo_url ?? '';
    form.permission_status = project.permission_status;
    form.is_featured = project.is_featured;
    form.status = project.status;
    form.visibility = project.visibility;
    form.published_at = project.published_at ?? '';
    form.sort_order = project.sort_order;
    form.tool_ids = [...project.tool_ids];
    form.clearErrors();
};

const submit = () => {
    const transformPayload = (data: {
        project_category_id: string | number;
        experience_id: string | number;
        title: string;
        slug: string;
        outcome_line: string;
        role: string;
        problem: string;
        constraints: string;
        approach: string;
        contribution: string;
        result: string;
        retrospective: string;
        started_on: string;
        ended_on: string;
        state: string;
        live_url: string;
        repo_url: string;
        permission_status: string;
        is_featured: boolean;
        status: string;
        visibility: string;
        published_at: string;
        sort_order: number;
        tool_ids: number[];
    }) => ({
        ...data,
        experience_id: data.experience_id === '' ? null : Number(data.experience_id),
    });

    if (editingId.value) {
        form.transform(transformPayload).put(route('control.projects.update', { project: editingId.value }), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.transform(transformPayload).post(route('control.projects.store'), {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteProject = (id: number) => {
    router.delete(route('control.projects.destroy', { project: id }), { preserveScroll: true });
};

const onGalleryFile = (event: Event) => {
    const input = event.target as HTMLInputElement;
    galleryForm.image = input.files?.[0] ?? null;
};

const uploadGallery = (projectId: number) => {
    galleryForm.post(route('control.projects.gallery.store', { project: projectId }), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => galleryForm.reset(),
    });
};

const removeGallery = (projectId: number, mediaId: number) => {
    router.delete(route('control.projects.gallery.destroy', { project: projectId, media: mediaId }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Projects — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Projects" description="Case studies with publishing permission gate and image gallery." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">{{ props.status }}</div>

            <div v-if="!props.hasProfile || props.categories.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Ensure your
                <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">profile</Link>
                and at least one
                <Link href="/control/work/project-categories" class="font-medium text-accent-hover underline underline-offset-4">project category</Link>
                exist first.
            </div>

            <template v-else>
                <form @submit.prevent="submit" class="space-y-5 rounded-2xl border border-rule bg-paper shadow-xs p-5">
                    <h2 class="text-sm font-semibold text-ink">{{ editingId ? 'Edit project' : 'New project' }}</h2>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="proj_title">Title</Label>
                            <Input id="proj_title" v-model="form.title" type="text" required />
                            <InputError :message="form.errors.title" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_cat">Category</Label>
                            <select
                                id="proj_cat"
                                v-model="form.project_category_id"
                                required
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option v-for="cat in props.categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                        </div>
                        <div class="grid gap-2 md:col-span-2">
                            <Label for="proj_outcome">One-line outcome</Label>
                            <Input id="proj_outcome" v-model="form.outcome_line" type="text" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_role">My role</Label>
                            <Input id="proj_role" v-model="form.role" type="text" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_exp">Linked experience (optional)</Label>
                            <select
                                id="proj_exp"
                                v-model="form.experience_id"
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="">None</option>
                                <option v-for="exp in props.experiences" :key="exp.id" :value="exp.id">{{ exp.label }}</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_start">Start date</Label>
                            <Input id="proj_start" v-model="form.started_on" type="date" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_end">End date</Label>
                            <Input id="proj_end" v-model="form.ended_on" type="date" />
                            <InputError :message="form.errors.ended_on" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_state">Project state</Label>
                            <select
                                id="proj_state"
                                v-model="form.state"
                                class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            >
                                <option value="live">Live</option>
                                <option value="building">Building</option>
                                <option value="retired">Retired</option>
                            </select>
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_sort">Sort order</Label>
                            <Input id="proj_sort" v-model.number="form.sort_order" type="number" min="0" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_live">Live URL (optional)</Label>
                            <Input id="proj_live" v-model="form.live_url" type="url" placeholder="https://..." />
                            <InputError :message="form.errors.live_url" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_repo">Repository URL (optional)</Label>
                            <Input id="proj_repo" v-model="form.repo_url" type="url" placeholder="https://..." />
                            <InputError :message="form.errors.repo_url" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-rule pt-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="proj_problem">Problem</Label>
                            <textarea
                                id="proj_problem"
                                v-model="form.problem"
                                rows="3"
                                class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_constraints">Constraints</Label>
                            <textarea
                                id="proj_constraints"
                                v-model="form.constraints"
                                rows="3"
                                class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_approach">Approach</Label>
                            <textarea
                                id="proj_approach"
                                v-model="form.approach"
                                rows="3"
                                class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_contrib">My contribution</Label>
                            <textarea
                                id="proj_contrib"
                                v-model="form.contribution"
                                rows="3"
                                class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_result">Result</Label>
                            <textarea
                                id="proj_result"
                                v-model="form.result"
                                rows="3"
                                class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            />
                        </div>
                        <div class="grid gap-2">
                            <Label for="proj_retro">What I would change</Label>
                            <textarea
                                id="proj_retro"
                                v-model="form.retrospective"
                                rows="3"
                                class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                            />
                        </div>
                    </div>

                    <div v-if="props.tools.length > 0" class="space-y-2 border-t border-rule pt-4">
                        <p class="text-xs font-semibold tracking-wider text-ink-muted uppercase">Technologies</p>
                        <div class="flex flex-wrap gap-3">
                            <label v-for="tool in props.tools" :key="tool.id" class="inline-flex items-center gap-2 text-sm text-ink">
                                <input v-model="form.tool_ids" type="checkbox" :value="tool.id" class="h-4 w-4 rounded border-rule accent-primary" />
                                {{ tool.name }}
                            </label>
                        </div>
                    </div>

                    <!-- Permission gate beside Publish (docs/08-admin-control-center.md) -->
                    <div class="space-y-3 border-t border-rule pt-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="grid gap-2">
                                <Label for="proj_perm">Permission status</Label>
                                <select
                                    id="proj_perm"
                                    v-model="form.permission_status"
                                    class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option v-for="opt in props.permissionOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                                </select>
                            </div>
                            <div class="grid gap-2">
                                <Label for="proj_status">Status</Label>
                                <select
                                    id="proj_status"
                                    v-model="form.status"
                                    class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option value="draft">Draft</option>
                                    <option v-if="props.canPublish" value="published" :disabled="!permissionAllowsPublishing">Published</option>
                                    <option value="archived">Archived</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>
                            <div class="grid gap-2">
                                <Label for="proj_vis">Visibility</Label>
                                <select
                                    id="proj_vis"
                                    v-model="form.visibility"
                                    class="h-10 rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                    <option value="public">Public</option>
                                </select>
                            </div>
                        </div>

                        <p v-if="!permissionAllowsPublishing" class="rounded-xl border border-destructive/40 bg-google-red-soft px-3 py-2 text-xs text-destructive">
                            Publishing is blocked while permission status is <strong>{{ form.permission_status }}</strong
                            >. Set permission to Granted or Not required first.
                        </p>

                        <label class="inline-flex items-center gap-2 text-sm text-ink">
                            <input v-model="form.is_featured" type="checkbox" class="h-4 w-4 rounded border-rule accent-primary" />
                            Featured project
                        </label>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Button type="submit" :disabled="form.processing">{{ editingId ? 'Update project' : 'Save project' }}</Button>
                        <Button v-if="editingId" type="button" variant="outline" @click="resetForm">Cancel</Button>
                    </div>
                </form>

                <div v-if="props.projects.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    No projects added yet.
                </div>

                <div v-else class="space-y-4">
                    <article v-for="project in props.projects" :key="project.id" class="space-y-4 rounded-2xl border border-rule bg-paper shadow-xs p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="font-semibold text-ink">
                                    {{ project.title }}
                                    <span
                                        v-if="project.is_featured"
                                        class="ml-2 inline-block rounded-full border border-accent-hover/30 bg-accent-soft px-2 py-0.5 font-mono text-[10px] font-semibold text-accent-hover uppercase"
                                    >
                                        Featured
                                    </span>
                                </p>
                                <p class="font-mono text-xs text-ink-muted">
                                    {{ project.category_name }} · {{ project.status }} / {{ project.visibility }} · permission:
                                    {{ project.permission_label }}
                                </p>
                                <p v-if="project.outcome_line" class="mt-1 text-sm text-ink-muted">{{ project.outcome_line }}</p>
                            </div>
                            <div class="flex shrink-0 flex-wrap gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <a :href="`/control/preview/project/${project.id}`">Preview</a>
                                </Button>
                                <Button type="button" variant="outline" size="sm" @click="editProject(project)">Edit</Button>
                                <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="deleteProject(project.id)">
                                    Delete
                                </Button>
                            </div>
                        </div>

                        <!-- Gallery -->
                        <div class="space-y-3 border-t border-rule pt-3">
                            <p class="text-xs font-semibold tracking-wider text-ink-muted uppercase">Gallery ({{ project.gallery.length }})</p>

                            <div v-if="project.gallery.length > 0" class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                                <div v-for="img in project.gallery" :key="img.id" class="rounded-xl border border-rule bg-paper-muted p-2">
                                    <img :src="img.url" :alt="img.alt" class="h-24 w-full object-cover" />
                                    <p class="mt-1 truncate text-[11px] text-ink-muted">{{ img.alt }}</p>
                                    <button
                                        v-if="props.canDelete"
                                        type="button"
                                        class="mt-1 text-[11px] text-destructive underline underline-offset-4"
                                        @click="removeGallery(project.id, img.id)"
                                    >
                                        Remove
                                    </button>
                                </div>
                            </div>

                            <form @submit.prevent="uploadGallery(project.id)" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                <input
                                    type="file"
                                    required
                                    accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                                    class="text-xs text-ink"
                                    @change="onGalleryFile"
                                />
                                <Input v-model="galleryForm.alt" type="text" placeholder="Alt text" class="sm:max-w-xs" />
                                <Button type="submit" size="sm" variant="secondary" :disabled="galleryForm.processing">Add image</Button>
                            </form>
                            <InputError :message="galleryForm.errors.image" />
                        </div>
                    </article>
                </div>
            </template>
        </div>
    </AppLayout>
</template>
