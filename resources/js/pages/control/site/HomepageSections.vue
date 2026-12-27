<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, ExternalLink, Plus, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface SectionField {
    name: string;
    label: string;
    type: 'text' | 'textarea' | 'number' | 'boolean';
    placeholder?: string;
    min?: number;
    max?: number;
}

interface SectionRow {
    id: number;
    type: string;
    label: string;
    description: string;
    config: Record<string, string | number | boolean>;
    is_enabled: boolean;
    sort_order: number;
    fields: SectionField[];
}

interface CatalogEntry {
    key: string;
    label: string;
    description: string;
    default_config: Record<string, string | number | boolean>;
    fields: SectionField[];
}

const props = defineProps<{
    items: SectionRow[];
    catalog: CatalogEntry[];
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Homepage sections', href: '/control/site/homepage-sections' },
];

const editingItem = ref<SectionRow | null>(null);
const selectedNewType = ref<string>(props.catalog[0]?.key ?? 'rich_text');

const editForm = useForm<{
    is_enabled: boolean;
    config: Record<string, string | number | boolean>;
}>({
    is_enabled: true,
    config: {},
});

const addForm = useForm<{
    type: string;
    is_enabled: boolean;
}>({
    type: selectedNewType.value,
    is_enabled: true,
});

const selectedCatalogEntry = computed(() => props.catalog.find((entry) => entry.key === selectedNewType.value) ?? null);

const startEdit = (item: SectionRow) => {
    editingItem.value = item;
    editForm.is_enabled = item.is_enabled;
    editForm.config = { ...item.config };
    editForm.clearErrors();
};

const closeEdit = () => {
    editingItem.value = null;
    editForm.reset();
    editForm.clearErrors();
};

const saveEdit = () => {
    if (!editingItem.value) return;

    editForm.put(route('control.homepage-sections.update', { pageSection: editingItem.value.id }), {
        preserveScroll: true,
        onSuccess: () => closeEdit(),
    });
};

const toggleEnabled = (item: SectionRow) => {
    router.put(route('control.homepage-sections.update', { pageSection: item.id }), { is_enabled: !item.is_enabled }, { preserveScroll: true });
};

const move = (index: number, direction: -1 | 1) => {
    const target = index + direction;
    if (target < 0 || target >= props.items.length) return;

    const ids = props.items.map((row) => row.id);
    const [moved] = ids.splice(index, 1);
    ids.splice(target, 0, moved);

    router.post(route('control.homepage-sections.reorder'), { ids }, { preserveScroll: true });
};

const addSection = () => {
    addForm.type = selectedNewType.value;
    addForm.is_enabled = true;
    addForm.post(route('control.homepage-sections.store'), { preserveScroll: true });
};

const initializeDefaults = () => {
    router.post(route('control.homepage-sections.initialize'), {}, { preserveScroll: true });
};

const deleteSection = (item: SectionRow) => {
    if (!confirm(`Remove "${item.label}" from the homepage?`)) return;

    router.delete(route('control.homepage-sections.destroy', { pageSection: item.id }), {
        preserveScroll: true,
        onSuccess: () => {
            if (editingItem.value?.id === item.id) {
                closeEdit();
            }
        },
    });
};

const configError = (fieldName: string): string | undefined => {
    return (editForm.errors as Record<string, string | undefined>)[`config.${fieldName}`];
};
</script>

<template>
    <Head title="Homepage sections — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <Heading title="Homepage sections" description="Enable, reorder, and configure the editorial bands on your public homepage." />

                <a
                    href="/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex h-10 shrink-0 items-center gap-2 rounded-full border border-rule bg-paper px-5 text-sm font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                >
                    <span>Preview homepage</span>
                    <ExternalLink class="h-4 w-4" />
                </a>
            </div>

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <div v-if="items.length === 0" class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-8 text-center">
                <h2 class="text-base font-semibold">No homepage sections configured yet</h2>
                <p class="mt-2 text-sm text-muted-foreground">
                    The public homepage currently uses the built-in default order. Initialize it to customize order, visibility, and headings.
                </p>
                <div class="mt-5">
                    <Button @click="initializeDefaults">Initialize default sections</Button>
                </div>
            </div>

            <div v-else class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-3 lg:col-span-8">
                    <div
                        v-for="(item, index) in items"
                        :key="item.id"
                        class="flex flex-col gap-3 rounded-2xl border border-rule bg-paper shadow-xs p-4 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-muted-foreground">{{ index + 1 }}.</span>
                                <h3 class="text-sm font-semibold">{{ item.label }}</h3>
                                <span class="rounded-full border border-rule bg-paper-muted px-2.5 py-0.5 font-mono text-[11px] text-muted-foreground">
                                    {{ item.type }}
                                </span>
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-[11px] font-medium"
                                    :class="item.is_enabled ? 'bg-google-green-soft text-ink' : 'bg-paper-muted text-ink-muted'"
                                >
                                    {{ item.is_enabled ? 'Enabled' : 'Hidden' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-muted-foreground">{{ item.description }}</p>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                            <Button
                                type="button"
                                variant="outline"
                                size="icon"
                                :disabled="index === 0"
                                title="Move up"
                                aria-label="Move section up"
                                @click="move(index, -1)"
                            >
                                <ArrowUp class="h-4 w-4" />
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                size="icon"
                                :disabled="index === items.length - 1"
                                title="Move down"
                                aria-label="Move section down"
                                @click="move(index, 1)"
                            >
                                <ArrowDown class="h-4 w-4" />
                            </Button>
                            <Button type="button" variant="outline" size="sm" @click="toggleEnabled(item)">
                                {{ item.is_enabled ? 'Hide' : 'Show' }}
                            </Button>
                            <Button type="button" variant="outline" size="sm" @click="startEdit(item)"> Configure </Button>
                            <Button
                                v-if="canDelete"
                                type="button"
                                variant="outline"
                                size="icon"
                                title="Remove section"
                                aria-label="Remove section"
                                @click="deleteSection(item)"
                            >
                                <Trash2 class="h-4 w-4" />
                            </Button>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-4">
                    <div v-if="editingItem" class="rounded-2xl border border-rule bg-paper shadow-xs p-5">
                        <h2 class="text-sm font-semibold">Configure: {{ editingItem.label }}</h2>
                        <p class="mt-1 text-xs text-muted-foreground">{{ editingItem.description }}</p>

                        <form class="mt-4 space-y-4" @submit.prevent="saveEdit">
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="editForm.is_enabled" type="checkbox" class="h-4 w-4 rounded border-rule text-primary focus:ring-primary/30" />
                                <span>Visible on homepage</span>
                            </label>

                            <div v-for="field in editingItem.fields" :key="field.name" class="space-y-1.5">
                                <template v-if="field.type === 'boolean'">
                                    <label class="flex items-center gap-2 text-sm">
                                        <input v-model="editForm.config[field.name]" type="checkbox" class="h-4 w-4 rounded border-rule text-primary focus:ring-primary/30" />
                                        <span>{{ field.label }}</span>
                                    </label>
                                </template>

                                <template v-else-if="field.type === 'textarea'">
                                    <Label :for="`cfg-${field.name}`">{{ field.label }}</Label>
                                    <textarea
                                        :id="`cfg-${field.name}`"
                                        v-model="editForm.config[field.name] as string"
                                        rows="4"
                                        :placeholder="field.placeholder"
                                        class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                    />
                                </template>

                                <template v-else-if="field.type === 'number'">
                                    <Label :for="`cfg-${field.name}`">{{ field.label }}</Label>
                                    <Input
                                        :id="`cfg-${field.name}`"
                                        v-model.number="editForm.config[field.name] as number"
                                        type="number"
                                        :min="field.min"
                                        :max="field.max"
                                    />
                                </template>

                                <template v-else>
                                    <Label :for="`cfg-${field.name}`">{{ field.label }}</Label>
                                    <Input
                                        :id="`cfg-${field.name}`"
                                        v-model="editForm.config[field.name] as string"
                                        type="text"
                                        :placeholder="field.placeholder"
                                    />
                                </template>

                                <InputError :message="configError(field.name)" />
                            </div>

                            <div class="flex items-center gap-2 pt-2">
                                <Button type="submit" :disabled="editForm.processing">Save section</Button>
                                <Button type="button" variant="outline" @click="closeEdit">Cancel</Button>
                            </div>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-rule bg-paper shadow-xs p-5">
                        <h2 class="text-sm font-semibold">Add section</h2>
                        <div class="mt-3 space-y-3">
                            <div class="space-y-1.5">
                                <Label for="new-section-type">Section type</Label>
                                <select
                                    id="new-section-type"
                                    v-model="selectedNewType"
                                    class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                >
                                    <option v-for="entry in catalog" :key="entry.key" :value="entry.key">
                                        {{ entry.label }}
                                    </option>
                                </select>
                            </div>
                            <p v-if="selectedCatalogEntry" class="text-xs text-muted-foreground">
                                {{ selectedCatalogEntry.description }}
                            </p>
                            <Button type="button" class="w-full" :disabled="addForm.processing" @click="addSection">
                                <Plus class="mr-2 h-4 w-4" />
                                Add to homepage
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
