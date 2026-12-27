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
import { AlertTriangle, ArrowDown, ArrowUp, ExternalLink, GripVertical, Plus, Trash2 } from 'lucide-vue-next';
import { reactive, ref } from 'vue';

interface VariantData {
    id: number;
    name: string;
    slug: string;
    headline: string | null;
    summary: string | null;
    visibility: string;
    template: string;
}

interface ResumeItemRow {
    id: number;
    section: string;
    itemable_type: string;
    itemable_id: number;
    title: string;
    override_text: string | null;
    sort_order: number;
    is_publicly_visible: boolean;
}

interface CandidateItem {
    id: number;
    label: string;
    is_publicly_visible: boolean;
}

const props = defineProps<{
    variant: VariantData;
    sections: Record<string, string>;
    templates: Record<string, string>;
    groupedItems: Record<string, ResumeItemRow[]>;
    candidates: Record<string, CandidateItem[]>;
    nonPublicWarnings: number;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Resume variants', href: '/control/resume/variants' },
    { title: props.variant.name, href: `/control/resume/variants/${props.variant.id}` },
];

const metaForm = useForm({
    name: props.variant.name,
    slug: props.variant.slug,
    headline: props.variant.headline ?? '',
    summary: props.variant.summary ?? '',
    visibility: props.variant.visibility,
    template: props.variant.template,
});

const saveMeta = () => {
    metaForm.put(route('control.resume-variants.update', { resumeVariant: props.variant.id }), {
        preserveScroll: true,
    });
};

useUnsavedChanges(() => metaForm.isDirty);

const selectedCandidate = reactive<Record<string, number | ''>>({});
const editingOverrideId = ref<number | null>(null);
const overrideDraft = ref('');
const confirmTarget = ref<ResumeItemRow | null>(null);
const dragItem = ref<{ section: string; index: number } | null>(null);

const availableCandidates = (sectionKey: string): CandidateItem[] => {
    const selectedIds = new Set((props.groupedItems[sectionKey] ?? []).map((item) => item.itemable_id));
    return (props.candidates[sectionKey] ?? []).filter((candidate) => !selectedIds.has(candidate.id));
};

const addItem = (sectionKey: string) => {
    const id = selectedCandidate[sectionKey];
    if (!id) return;

    router.post(
        route('control.resume-items.store', { resumeVariant: props.variant.id }),
        { section: sectionKey, itemable_id: id },
        {
            preserveScroll: true,
            onSuccess: () => {
                selectedCandidate[sectionKey] = '';
            },
        },
    );
};

const moveItem = (sectionKey: string, index: number, direction: -1 | 1) => {
    const list = props.groupedItems[sectionKey] ?? [];
    const target = index + direction;
    if (target < 0 || target >= list.length) return;

    const ids = list.map((item) => item.id);
    const [moved] = ids.splice(index, 1);
    ids.splice(target, 0, moved);

    router.post(route('control.resume-items.reorder', { resumeVariant: props.variant.id }), { section: sectionKey, ids }, { preserveScroll: true });
};

const startOverride = (item: ResumeItemRow) => {
    editingOverrideId.value = item.id;
    overrideDraft.value = item.override_text ?? '';
};

const saveOverride = (item: ResumeItemRow) => {
    router.put(
        route('control.resume-items.update', { resumeVariant: props.variant.id, resumeItem: item.id }),
        { override_text: overrideDraft.value || null },
        {
            preserveScroll: true,
            onSuccess: () => {
                editingOverrideId.value = null;
            },
        },
    );
};

const onDragStartItem = (sectionKey: string, index: number) => {
    dragItem.value = { section: sectionKey, index };
};

const onDropItem = (sectionKey: string, targetIndex: number) => {
    if (!dragItem.value || dragItem.value.section !== sectionKey || dragItem.value.index === targetIndex) {
        dragItem.value = null;
        return;
    }
    const list = props.groupedItems[sectionKey] ?? [];
    const ids = list.map((item) => item.id);
    const [moved] = ids.splice(dragItem.value.index, 1);
    ids.splice(targetIndex, 0, moved);
    dragItem.value = null;
    router.post(route('control.resume-items.reorder', { resumeVariant: props.variant.id }), { section: sectionKey, ids }, { preserveScroll: true });
};

const confirmRemoveItem = () => {
    if (!confirmTarget.value) return;
    const item = confirmTarget.value;
    confirmTarget.value = null;
    router.delete(route('control.resume-items.destroy', { resumeVariant: props.variant.id, resumeItem: item.id }), { preserveScroll: true });
};
</script>

<template>
    <Head :title="`${variant.name} — Resume variant`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <Heading
                    :title="variant.name"
                    description="Configure summary wording, select records per section, reorder items, and set optional text overrides."
                />
                <div class="flex shrink-0 items-center gap-2">
                    <a
                        :href="route('control.resume-variants.preview', { resumeVariant: variant.id })"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex h-9 items-center gap-1.5 rounded-full border border-rule bg-paper px-4 text-xs font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                    >
                        <ExternalLink class="h-3.5 w-3.5" />
                        Live preview
                    </a>
                    <Button as-child variant="outline" size="sm">
                        <Link :href="route('control.resume-variants.index')">Back to variants</Link>
                    </Button>
                </div>
            </div>

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <div
                v-if="variant.visibility === 'public' && nonPublicWarnings > 0"
                class="flex items-start gap-3 border border-destructive/40 bg-destructive/5 px-4 py-3 text-sm"
            >
                <AlertTriangle class="mt-0.5 h-4 w-4 shrink-0 text-destructive" />
                <p>
                    This variant is set to <strong>public</strong>, but {{ nonPublicWarnings }} selected
                    {{ nonPublicWarnings === 1 ? 'item is' : 'items are' }} draft, private, or awaiting publishing permission.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                        <h2 class="text-sm font-semibold">Variant settings</h2>
                        <form class="mt-4 space-y-4" @submit.prevent="saveMeta">
                            <div class="space-y-1.5">
                                <Label for="edit-name">Variant name</Label>
                                <Input id="edit-name" v-model="metaForm.name" type="text" required />
                                <InputError :message="metaForm.errors.name" />
                            </div>

                            <div class="space-y-1.5">
                                <Label for="edit-slug">Slug</Label>
                                <Input id="edit-slug" v-model="metaForm.slug" type="text" required />
                                <InputError :message="metaForm.errors.slug" />
                            </div>

                            <div class="space-y-1.5">
                                <Label for="edit-headline">Headline</Label>
                                <Input id="edit-headline" v-model="metaForm.headline" type="text" />
                                <InputError :message="metaForm.errors.headline" />
                            </div>

                            <div class="space-y-1.5">
                                <Label for="edit-summary">Summary</Label>
                                <Textarea id="edit-summary" v-model="metaForm.summary" rows="5" />
                                <InputError :message="metaForm.errors.summary" />
                            </div>

                            <div class="space-y-1.5">
                                <Label for="edit-visibility">Visibility</Label>
                                <Select id="edit-visibility" v-model="metaForm.visibility">
                                    <option value="private">Private</option>
                                    <option value="unlisted">Unlisted</option>
                                    <option value="public">Public</option>
                                </Select>
                                <InputError :message="metaForm.errors.visibility" />
                            </div>

                            <div class="space-y-1.5">
                                <Label for="edit-template">Template</Label>
                                <Select id="edit-template" v-model="metaForm.template">
                                    <option v-for="(label, key) in props.templates" :key="key" :value="key">
                                        {{ label }}
                                    </option>
                                </Select>
                                <InputError :message="metaForm.errors.template" />
                            </div>

                            <Button type="submit" class="w-full" :disabled="metaForm.processing">Save settings</Button>
                        </form>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-8">
                    <div
                        v-for="(sectionLabel, sectionKey) in props.sections"
                        :key="sectionKey"
                        class="rounded-2xl border border-rule bg-paper p-5 shadow-xs"
                    >
                        <div class="flex flex-col gap-3 border-b border-border pb-3 sm:flex-row sm:items-center sm:justify-between">
                            <h2 class="text-sm font-semibold">
                                {{ sectionLabel }}
                                <span class="ml-1 font-mono text-xs font-normal text-muted-foreground">
                                    ({{ (props.groupedItems[sectionKey] ?? []).length }})
                                </span>
                            </h2>

                            <div v-if="availableCandidates(sectionKey).length > 0" class="flex items-center gap-2">
                                <select
                                    v-model="selectedCandidate[sectionKey]"
                                    class="h-9 max-w-[240px] rounded-xl border border-rule bg-paper px-3 text-xs text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                    :aria-label="`Select ${sectionLabel} item`"
                                >
                                    <option value="">Add {{ sectionLabel.toLowerCase() }}...</option>
                                    <option v-for="candidate in availableCandidates(sectionKey)" :key="candidate.id" :value="candidate.id">
                                        {{ candidate.label }}{{ !candidate.is_publicly_visible ? ' [not public]' : '' }}
                                    </option>
                                </select>
                                <Button type="button" size="sm" variant="outline" @click="addItem(sectionKey)">
                                    <Plus class="mr-1 h-3.5 w-3.5" />
                                    Add
                                </Button>
                            </div>
                        </div>

                        <p v-if="(props.groupedItems[sectionKey] ?? []).length === 0" class="mt-3 text-xs text-muted-foreground">
                            No items selected for this section. Empty sections are omitted from the resume.
                        </p>

                        <ul v-else class="mt-3 divide-y divide-border">
                            <li
                                v-for="(item, index) in props.groupedItems[sectionKey]"
                                :key="item.id"
                                draggable="true"
                                class="py-3"
                                @dragstart="onDragStartItem(sectionKey, index)"
                                @dragover.prevent
                                @drop.prevent="onDropItem(sectionKey, index)"
                            >
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <GripVertical class="hidden h-3.5 w-3.5 cursor-grab text-ink-muted sm:inline-block" aria-hidden="true" />
                                            <span class="text-sm font-medium">{{ item.title }}</span>
                                            <span
                                                v-if="!item.is_publicly_visible"
                                                class="rounded-full border border-destructive/40 bg-google-red-soft px-2.5 py-0.5 text-[10px] font-medium text-destructive uppercase"
                                            >
                                                Not public
                                            </span>
                                            <span
                                                v-if="item.override_text"
                                                class="rounded-full border border-rule bg-paper-muted px-2.5 py-0.5 text-[10px] text-muted-foreground uppercase"
                                            >
                                                Custom text
                                            </span>
                                        </div>
                                        <p v-if="item.override_text && editingOverrideId !== item.id" class="mt-1 text-xs text-muted-foreground">
                                            {{ item.override_text }}
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-1">
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="icon"
                                            :disabled="index === 0"
                                            aria-label="Move item up"
                                            @click="moveItem(sectionKey, index, -1)"
                                        >
                                            <ArrowUp class="h-3.5 w-3.5" />
                                        </Button>
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="icon"
                                            :disabled="index === (props.groupedItems[sectionKey] ?? []).length - 1"
                                            aria-label="Move item down"
                                            @click="moveItem(sectionKey, index, 1)"
                                        >
                                            <ArrowDown class="h-3.5 w-3.5" />
                                        </Button>
                                        <Button type="button" variant="outline" size="sm" @click="startOverride(item)"> Override text </Button>
                                        <Button
                                            v-if="canDelete"
                                            type="button"
                                            variant="outline"
                                            size="icon"
                                            aria-label="Remove item"
                                            @click="confirmTarget = item"
                                        >
                                            <Trash2 class="h-3.5 w-3.5" />
                                        </Button>
                                    </div>
                                </div>

                                <div v-if="editingOverrideId === item.id" class="mt-3 space-y-2 border-t border-border pt-3">
                                    <Label :for="`override-${item.id}`" class="text-xs">Variant-specific text override</Label>
                                    <textarea
                                        :id="`override-${item.id}`"
                                        v-model="overrideDraft"
                                        rows="3"
                                        placeholder="Optional wording used only in this resume variant..."
                                        class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-xs text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                    />
                                    <div class="flex items-center gap-2">
                                        <Button type="button" size="sm" @click="saveOverride(item)">Save override</Button>
                                        <Button type="button" size="sm" variant="outline" @click="editingOverrideId = null">Cancel</Button>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Remove resume item"
                :description="confirmTarget ? `Remove '${confirmTarget.title}' from this resume variant?` : ''"
                confirm-label="Remove"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmRemoveItem"
            />
        </div>
    </AppLayout>
</template>
