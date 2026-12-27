<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { AlertTriangle, Download, Globe, RefreshCw } from 'lucide-vue-next';
import { computed } from 'vue';

interface VariantOption {
    id: number;
    name: string;
    slug: string;
    visibility: string;
    next_version: string;
    non_public_count: number;
}

interface VersionRow {
    id: number;
    resume_variant_id: number;
    variant_name: string;
    variant_slug: string | null;
    variant_visibility: string | null;
    version: string;
    label: string | null;
    pdf_status: 'pending' | 'generating' | 'ready' | 'failed';
    pdf_error: string | null;
    is_public: boolean;
    profile_changed_since: boolean;
    download_filename: string;
    created_by_name: string | null;
    created_at: string | null;
}

const props = defineProps<{
    variants: VariantOption[];
    versions: VersionRow[];
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Resume versions', href: '/control/resume/versions' },
];

const form = useForm({
    variant_id: props.variants[0]?.id ?? '',
    label: '',
    make_public: false,
    confirm_non_public: false,
});

const selectedVariant = computed(() => props.variants.find((v) => v.id === Number(form.variant_id)) ?? null);

const createVersion = () => {
    if (!form.variant_id) return;

    form.post(route('control.resume-versions.store', { resumeVariant: form.variant_id }), {
        preserveScroll: true,
        onSuccess: () => {
            form.label = '';
            form.make_public = false;
            form.confirm_non_public = false;
        },
    });
};

const publishVersion = (version: VersionRow) => {
    router.post(route('control.resume-versions.publish', { resumeVersion: version.id }), {}, { preserveScroll: true });
};

const retryPdf = (version: VersionRow) => {
    router.post(route('control.resume-versions.retry', { resumeVersion: version.id }), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Resume versions — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading
                title="Resume versions"
                description="Freeze immutable JSON snapshots and generate ATS-friendly A4 PDFs. Existing versions never change when you edit your profile."
            />

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div v-if="versions.length === 0" class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-8 text-center">
                        <h2 class="text-base font-semibold">No frozen versions yet</h2>
                        <p class="mt-2 text-sm text-muted-foreground">
                            Create a version snapshot on the right to freeze the current profile data and generate its PDF.
                        </p>
                    </div>

                    <div v-else class="space-y-3">
                        <div v-for="ver in versions" :key="ver.id" class="rounded-2xl border border-rule bg-paper p-4 shadow-xs">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold">{{ ver.variant_name }}</span>
                                        <span class="rounded-full border border-rule bg-paper-muted px-2.5 py-0.5 font-mono text-xs"
                                            >v{{ ver.version }}</span
                                        >
                                        <span
                                            v-if="ver.is_public"
                                            class="rounded-full bg-primary px-2.5 py-0.5 text-[10px] font-semibold text-primary-foreground uppercase"
                                        >
                                            Public
                                        </span>
                                        <span
                                            class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] uppercase"
                                            :class="{
                                                'border-rule bg-paper-muted text-ink-muted':
                                                    ver.pdf_status === 'pending' || ver.pdf_status === 'generating',
                                                'border-google-green/40 bg-google-green-soft text-ink': ver.pdf_status === 'ready',
                                                'border-destructive/50 bg-google-red-soft text-destructive': ver.pdf_status === 'failed',
                                            }"
                                        >
                                            PDF: {{ ver.pdf_status }}
                                        </span>
                                    </div>

                                    <p v-if="ver.label" class="mt-1 text-xs text-foreground">{{ ver.label }}</p>
                                    <p class="mt-1 font-mono text-[11px] text-muted-foreground">
                                        {{ ver.created_at }}
                                        <span v-if="ver.created_by_name"> &middot; by {{ ver.created_by_name }}</span>
                                    </p>

                                    <p
                                        v-if="ver.profile_changed_since"
                                        class="mt-2 inline-flex items-center gap-1.5 rounded-full border border-rule bg-paper-muted px-3 py-0.5 text-[11px] text-ink-muted"
                                    >
                                        <AlertTriangle class="h-3 w-3" />
                                        Profile changed since this version
                                    </p>

                                    <p v-if="ver.pdf_status === 'failed' && ver.pdf_error" class="mt-2 text-xs text-destructive">
                                        {{ ver.pdf_error }}
                                    </p>
                                </div>

                                <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                                    <a
                                        v-if="ver.pdf_status === 'ready'"
                                        :href="route('control.resume-versions.download', { resumeVersion: ver.id })"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-full border border-rule bg-paper px-3.5 text-xs font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                                    >
                                        <Download class="h-3.5 w-3.5" />
                                        PDF
                                    </a>
                                    <Button v-if="ver.pdf_status === 'failed'" type="button" variant="outline" size="sm" @click="retryPdf(ver)">
                                        <RefreshCw class="mr-1.5 h-3.5 w-3.5" />
                                        Retry PDF
                                    </Button>
                                    <Button v-if="!ver.is_public" type="button" variant="outline" size="sm" @click="publishVersion(ver)">
                                        <Globe class="mr-1.5 h-3.5 w-3.5" />
                                        Set public
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <div class="rounded-2xl border border-rule bg-paper p-5 shadow-xs">
                        <h2 class="text-sm font-semibold">Create new version</h2>
                        <form class="mt-4 space-y-4" @submit.prevent="createVersion">
                            <div class="space-y-1.5">
                                <Label for="ver-variant">Variant</Label>
                                <select
                                    id="ver-variant"
                                    v-model="form.variant_id"
                                    class="h-10 w-full rounded-xl border border-rule bg-paper px-3.5 text-sm text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                                    required
                                >
                                    <option v-for="variant in props.variants" :key="variant.id" :value="variant.id">
                                        {{ variant.name }} (next: v{{ variant.next_version }})
                                    </option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <Label for="ver-label">Label (optional)</Label>
                                <Input id="ver-label" v-model="form.label" type="text" placeholder="e.g. Sent to Acme Corp" />
                                <InputError :message="form.errors.label" />
                            </div>

                            <label class="flex items-center gap-2 text-sm">
                                <input
                                    v-model="form.make_public"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-rule text-primary focus:ring-primary/30"
                                />
                                <span>Mark as public version for this variant</span>
                            </label>

                            <div
                                v-if="form.make_public && selectedVariant && selectedVariant.non_public_count > 0"
                                class="space-y-2 border border-destructive/40 bg-destructive/5 p-3 text-xs"
                            >
                                <p>
                                    This variant contains <strong>{{ selectedVariant.non_public_count }}</strong> draft, private, or unpermitted
                                    {{ selectedVariant.non_public_count === 1 ? 'item' : 'items' }}.
                                </p>
                                <label class="flex items-start gap-2">
                                    <input
                                        v-model="form.confirm_non_public"
                                        type="checkbox"
                                        class="mt-0.5 h-4 w-4 rounded border-rule text-primary focus:ring-primary/30"
                                    />
                                    <span>I confirm including these items in a public resume version.</span>
                                </label>
                                <InputError :message="form.errors.confirm_non_public" />
                            </div>

                            <Button type="submit" class="w-full" :disabled="form.processing || props.variants.length === 0">
                                Create snapshot &amp; queue PDF
                            </Button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
