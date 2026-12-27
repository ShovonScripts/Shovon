<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Copy, ExternalLink, Pencil, Plus, Trash2 } from 'lucide-vue-next';

interface VariantRow {
    id: number;
    name: string;
    slug: string;
    headline: string | null;
    visibility: string;
    template: string;
    items_count: number;
    updated_at: string | null;
}

const props = defineProps<{
    hasProfile: boolean;
    items: VariantRow[];
    templates: Record<string, string>;
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Resume variants', href: '/control/resume/variants' },
];

const form = useForm({
    name: '',
    slug: '',
    headline: '',
    summary: '',
    visibility: 'private',
    template: 'ats-classic',
});

const submit = () => {
    form.post(route('control.resume-variants.store'), {
        preserveScroll: true,
    });
};

const duplicateVariant = (variant: VariantRow) => {
    router.post(route('control.resume-variants.duplicate', { resumeVariant: variant.id }), {}, { preserveScroll: true });
};

const deleteVariant = (variant: VariantRow) => {
    if (!confirm(`Delete resume variant "${variant.name}"?`)) return;
    router.delete(route('control.resume-variants.destroy', { resumeVariant: variant.id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Resume variants — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading
                title="Resume variants"
                description="Create targeted resumes from your single master profile. Each variant picks items, order, and optional wording."
            />

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <div v-if="!hasProfile" class="rounded-2xl border border-rule bg-paper-muted p-4 text-sm text-ink-muted">
                Please create your profile in
                <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">Identity → Profile</Link>
                before creating resume variants.
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div v-if="items.length === 0" class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-8 text-center">
                        <h2 class="text-base font-semibold">No resume variants yet</h2>
                        <p class="mt-2 text-sm text-muted-foreground">
                            Create your first targeted variant on the right (for example: Full-Stack Developer, Digital Systems &amp; Product, or
                            Complete CV).
                        </p>
                    </div>

                    <div v-else class="space-y-3">
                        <div
                            v-for="variant in items"
                            :key="variant.id"
                            class="flex flex-col gap-3 rounded-2xl border border-rule bg-paper shadow-xs p-4 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm font-semibold">{{ variant.name }}</h3>
                                    <span class="rounded-full border border-rule bg-paper-muted px-2.5 py-0.5 font-mono text-[11px] text-muted-foreground uppercase">
                                        {{ variant.visibility }}
                                    </span>
                                    <span class="font-mono text-xs text-muted-foreground">
                                        {{ variant.items_count }} {{ variant.items_count === 1 ? 'item' : 'items' }}
                                    </span>
                                </div>
                                <p v-if="variant.headline" class="mt-1 text-xs text-muted-foreground">{{ variant.headline }}</p>
                                <p class="mt-1 font-mono text-[11px] text-muted-foreground">/{{ variant.slug }}</p>
                            </div>

                            <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                                <Button as-child variant="outline" size="sm">
                                    <Link :href="route('control.resume-variants.edit', { resumeVariant: variant.id })">
                                        <Pencil class="mr-1.5 h-3.5 w-3.5" />
                                        Edit items
                                    </Link>
                                </Button>
                                <a
                                    :href="route('control.resume-variants.preview', { resumeVariant: variant.id })"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex h-8 items-center rounded-full border border-rule bg-paper px-3.5 text-xs font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                                >
                                    <ExternalLink class="mr-1.5 h-3.5 w-3.5" />
                                    Preview
                                </a>
                                <Button type="button" variant="outline" size="sm" @click="duplicateVariant(variant)">
                                    <Copy class="mr-1.5 h-3.5 w-3.5" />
                                    Duplicate
                                </Button>
                                <Button
                                    v-if="canDelete"
                                    type="button"
                                    variant="outline"
                                    size="icon"
                                    title="Delete variant"
                                    aria-label="Delete variant"
                                    @click="deleteVariant(variant)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-rule bg-paper shadow-xs p-5">
                        <h2 class="text-sm font-semibold">New resume variant</h2>
                        <form class="mt-4 space-y-4" @submit.prevent="submit">
                            <div class="space-y-1.5">
                                <Label for="variant-name">Variant name</Label>
                                <Input id="variant-name" v-model="form.name" type="text" placeholder="Full-Stack Developer" required />
                                <InputError :message="form.errors.name" />
                            </div>

                            <div class="space-y-1.5">
                                <Label for="variant-slug">Slug (optional)</Label>
                                <Input id="variant-slug" v-model="form.slug" type="text" placeholder="full-stack-developer" />
                                <InputError :message="form.errors.slug" />
                            </div>

                            <div class="space-y-1.5">
                                <Label for="variant-headline">Resume headline</Label>
                                <Input
                                    id="variant-headline"
                                    v-model="form.headline"
                                    type="text"
                                    placeholder="Full-Stack Web Developer & Digital Systems Lead"
                                />
                                <InputError :message="form.errors.headline" />
                            </div>

                            <div class="space-y-1.5">
                                <Label for="variant-summary">Targeted summary</Label>
                                <textarea
                                    id="variant-summary"
                                    v-model="form.summary"
                                    rows="4"
                                    placeholder="Concise summary tailored to this role..."
                                    class="w-full rounded-xl border border-rule bg-paper px-3.5 py-2.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                />
                                <InputError :message="form.errors.summary" />
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="space-y-1.5">
                                    <Label for="variant-visibility">Visibility</Label>
                                    <select
                                        id="variant-visibility"
                                        v-model="form.visibility"
                                        class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                    >
                                        <option value="private">Private</option>
                                        <option value="unlisted">Unlisted</option>
                                        <option value="public">Public</option>
                                    </select>
                                    <InputError :message="form.errors.visibility" />
                                </div>

                                <div class="space-y-1.5">
                                    <Label for="variant-template">Template</Label>
                                    <select
                                        id="variant-template"
                                        v-model="form.template"
                                        class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                    >
                                        <option v-for="(label, key) in props.templates" :key="key" :value="key">
                                            {{ label }}
                                        </option>
                                    </select>
                                    <InputError :message="form.errors.template" />
                                </div>
                            </div>

                            <Button type="submit" class="w-full" :disabled="form.processing || !hasProfile">
                                <Plus class="mr-2 h-4 w-4" />
                                Create variant
                            </Button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
