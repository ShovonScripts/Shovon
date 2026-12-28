<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface SystemSettingsData {
    site_name: string;
    footer_tagline: string;
    analytics_enabled: boolean;
    contact_form_enabled: boolean;
    force_noindex: boolean;
    logo_url: string | null;
    logo_dark_url: string | null;
}

interface EnvironmentSummary {
    app_env: string;
    app_url: string;
    is_https: boolean;
    php_version: string;
    laravel_version: string;
    db_connection: string;
    queue_connection: string;
    mail_mailer: string;
    proc_open_available: boolean;
    backup_disks: string;
}

interface BackupSummary {
    status: string;
    disk: string | null;
    path: string | null;
    ran_at: string | null;
    message: string | null;
}

const props = defineProps<{
    settings: SystemSettingsData;
    environment: EnvironmentSummary;
    lastBackup: BackupSummary | null;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'System settings', href: '/control/system/settings' },
];

const form = useForm({
    site_name: props.settings.site_name,
    footer_tagline: props.settings.footer_tagline,
    analytics_enabled: props.settings.analytics_enabled,
    contact_form_enabled: props.settings.contact_form_enabled,
    force_noindex: props.settings.force_noindex,
    logo: null as File | null,
    logo_dark: null as File | null,
    remove_logo: false as boolean,
    remove_logo_dark: false as boolean,
});

const logoPreview = ref<string | null>(props.settings.logo_url);
const logoDarkPreview = ref<string | null>(props.settings.logo_dark_url);

const onLogoChange = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    form.logo = file;
    if (file) {
        form.remove_logo = false;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const onLogoDarkChange = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    form.logo_dark = file;
    if (file) {
        form.remove_logo_dark = false;
        logoDarkPreview.value = URL.createObjectURL(file);
    }
};

const clearLogo = () => {
    form.logo = null;
    form.remove_logo = true;
    logoPreview.value = null;
};

const clearLogoDark = () => {
    form.logo_dark = null;
    form.remove_logo_dark = true;
    logoDarkPreview.value = null;
};

const backupForm = useForm<Record<string, never>>({});

const backupError = computed(() => (backupForm.errors as Record<string, string | undefined>).backup);

const submit = () => {
    form.post('/control/system/settings', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.logo = null;
            form.logo_dark = null;
            form.remove_logo = false;
            form.remove_logo_dark = false;
            logoPreview.value = props.settings.logo_url;
            logoDarkPreview.value = props.settings.logo_dark_url;
        },
    });
};

const runBackupNow = () => {
    backupForm.post('/control/system/settings/backup', {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="System settings — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
            <Heading
                title="System settings"
                description="Owner-only global platform controls, database backup verification, and hosting diagnostics."
            />

            <div
                v-if="props.status"
                class="rounded-2xl border border-google-green/35 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink"
                role="status"
            >
                {{ props.status }}
            </div>

            <div
                v-if="backupError"
                class="rounded-2xl border border-destructive/40 bg-google-red-soft px-4 py-3 text-sm text-destructive"
                role="alert"
            >
                {{ backupError }}
            </div>

            <form @submit.prevent="submit" class="space-y-6 rounded-3xl border border-rule bg-paper p-6 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-google-blue" aria-hidden="true"></span>
                    <h2 class="font-display text-base font-semibold text-ink">Platform defaults &amp; public controls</h2>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="site_name">Brand / Site name</Label>
                        <Input id="site_name" v-model="form.site_name" type="text" maxlength="60" required />
                        <InputError :message="form.errors.site_name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="footer_tagline">Public footer tagline</Label>
                        <Input id="footer_tagline" v-model="form.footer_tagline" type="text" maxlength="180" />
                        <InputError :message="form.errors.footer_tagline" />
                    </div>
                </div>

                <!-- Brand Logo Upload -->
                <div class="space-y-4 border-t border-rule pt-5">
                    <div>
                        <h3 class="font-display text-sm font-semibold text-ink">Site logo</h3>
                        <p class="mt-1 text-xs text-ink-muted">
                            Recommended: <strong>320 × 80 px</strong> (4:1 horizontal wordmark) or <strong>128 × 128 px / 512 × 512 px</strong>
                            square icon mark. Formats: transparent <strong>PNG, WebP, or SVG</strong> (max 2 MB). Rendered at 32 px height in
                            the header and footer.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="space-y-3 rounded-2xl border border-rule bg-paper-muted p-4">
                            <div class="flex items-center justify-between gap-2">
                                <Label for="logo">Logo (Light mode / default)</Label>
                                <button
                                    v-if="logoPreview"
                                    type="button"
                                    class="text-xs font-medium text-destructive hover:underline"
                                    @click="clearLogo"
                                >
                                    Remove
                                </button>
                            </div>

                            <div class="flex h-16 items-center justify-center rounded-xl border border-rule bg-white px-4">
                                <img
                                    v-if="logoPreview"
                                    :src="logoPreview"
                                    alt="Light mode logo preview"
                                    class="h-8 w-auto max-w-[180px] object-contain"
                                />
                                <span v-else class="text-xs text-[#5f6368]">Using default dots + "{{ form.site_name }}"</span>
                            </div>

                            <input
                                id="logo"
                                type="file"
                                accept=".png,.webp,.jpg,.jpeg,.svg,image/png,image/webp,image/jpeg,image/svg+xml"
                                class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-full file:border file:border-rule file:bg-paper file:px-4 file:py-1.5 file:text-xs file:font-medium file:text-ink hover:file:bg-surface-tonal"
                                @change="onLogoChange"
                            />
                            <InputError :message="form.errors.logo" />
                        </div>

                        <div class="space-y-3 rounded-2xl border border-rule bg-paper-muted p-4">
                            <div class="flex items-center justify-between gap-2">
                                <Label for="logo_dark">Dark mode logo (optional)</Label>
                                <button
                                    v-if="logoDarkPreview"
                                    type="button"
                                    class="text-xs font-medium text-destructive hover:underline"
                                    @click="clearLogoDark"
                                >
                                    Remove
                                </button>
                            </div>

                            <div class="flex h-16 items-center justify-center rounded-xl border border-[#3c4043] bg-[#131314] px-4">
                                <img
                                    v-if="logoDarkPreview || logoPreview"
                                    :src="logoDarkPreview || logoPreview!"
                                    alt="Dark mode logo preview"
                                    class="h-8 w-auto max-w-[180px] object-contain"
                                />
                                <span v-else class="text-xs text-[#9aa0a6]">Using default dots + "{{ form.site_name }}"</span>
                            </div>

                            <input
                                id="logo_dark"
                                type="file"
                                accept=".png,.webp,.jpg,.jpeg,.svg,image/png,image/webp,image/jpeg,image/svg+xml"
                                class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-full file:border file:border-rule file:bg-paper file:px-4 file:py-1.5 file:text-xs file:font-medium file:text-ink hover:file:bg-surface-tonal"
                                @change="onLogoDarkChange"
                            />
                            <InputError :message="form.errors.logo_dark" />
                        </div>
                    </div>
                </div>

                <div class="space-y-3 border-t border-rule pt-5">
                    <label class="flex items-start gap-3 text-sm text-ink">
                        <input v-model="form.analytics_enabled" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-rule accent-primary" />
                        <span>
                            <span class="font-medium">Enable cookieless first-party analytics</span>
                            <span class="block text-xs text-ink-muted">Records anonymous daily page view and external referrer counts.</span>
                        </span>
                    </label>

                    <label class="flex items-start gap-3 text-sm text-ink">
                        <input v-model="form.contact_form_enabled" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-rule accent-primary" />
                        <span>
                            <span class="font-medium">Accept public contact form submissions</span>
                            <span class="block text-xs text-ink-muted"
                                >When unchecked, `/contact` shows direct email/location details without the message form.</span
                            >
                        </span>
                    </label>

                    <label class="flex items-start gap-3 text-sm text-ink">
                        <input v-model="form.force_noindex" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-rule accent-primary" />
                        <span>
                            <span class="font-medium">Discourage search engines (`noindex` across public site)</span>
                            <span class="block text-xs text-ink-muted"
                                >Turn on temporarily while entering drafts; turn off when ready for Google Search.</span
                            >
                        </span>
                    </label>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Button type="submit" :disabled="form.processing">Save system settings</Button>
                </div>
            </form>

            <!-- Database Backup & Verify -->
            <section class="space-y-4 rounded-3xl border border-rule bg-paper p-6 shadow-xs">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-google-green" aria-hidden="true"></span>
                            <h2 class="font-display text-base font-semibold text-ink">Database backup &amp; restore check</h2>
                        </div>
                        <p class="mt-1 text-sm text-ink-muted">
                            Runs a pure-PHP SQL snapshot (safe for cPanel shared hosting) and verifies archive integrity.
                        </p>
                    </div>
                    <Button type="button" variant="secondary" :disabled="backupForm.processing" @click="runBackupNow">
                        {{ backupForm.processing ? 'Running backup...' : 'Run backup & verify now' }}
                    </Button>
                </div>

                <div v-if="props.lastBackup" class="rounded-2xl border border-rule bg-paper-muted p-4 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 font-mono text-xs font-semibold uppercase"
                            :class="props.lastBackup.status === 'ok' ? 'bg-google-green-soft text-ink' : 'bg-google-red-soft text-destructive'"
                        >
                            {{ props.lastBackup.status === 'ok' ? 'Healthy' : 'Failed' }}
                        </span>
                        <span v-if="props.lastBackup.ran_at" class="font-mono text-xs text-ink-muted">{{ props.lastBackup.ran_at }}</span>
                    </div>
                    <p v-if="props.lastBackup.message" class="mt-2 text-ink">{{ props.lastBackup.message }}</p>
                    <p v-if="props.lastBackup.path" class="mt-1 font-mono text-xs break-all text-ink-muted">
                        {{ props.lastBackup.disk }}:{{ props.lastBackup.path }}
                    </p>
                </div>
                <div v-else class="rounded-2xl border border-rule bg-paper-muted p-4 text-sm text-ink-muted">
                    No backup has been run yet. Click <strong>Run backup &amp; verify now</strong> to create and verify your first snapshot.
                </div>
            </section>

            <!-- Hosting & Runtime Diagnostics -->
            <section class="space-y-4 rounded-3xl border border-rule bg-paper p-6 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-google-yellow" aria-hidden="true"></span>
                    <h2 class="font-display text-base font-semibold text-ink">Hosting &amp; runtime diagnostics</h2>
                </div>

                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-2xl border border-rule bg-paper-muted p-4">
                        <dt class="text-xs font-medium tracking-wider text-ink-muted uppercase">Environment</dt>
                        <dd class="mt-1 font-mono text-sm font-semibold text-ink">{{ props.environment.app_env }}</dd>
                    </div>
                    <div class="rounded-2xl border border-rule bg-paper-muted p-4">
                        <dt class="text-xs font-medium tracking-wider text-ink-muted uppercase">App URL</dt>
                        <dd class="mt-1 font-mono text-xs break-all text-ink">{{ props.environment.app_url }}</dd>
                    </div>
                    <div class="rounded-2xl border border-rule bg-paper-muted p-4">
                        <dt class="text-xs font-medium tracking-wider text-ink-muted uppercase">PHP / Laravel</dt>
                        <dd class="mt-1 font-mono text-sm font-semibold text-ink">
                            {{ props.environment.php_version }} / {{ props.environment.laravel_version }}
                        </dd>
                    </div>
                    <div class="rounded-2xl border border-rule bg-paper-muted p-4">
                        <dt class="text-xs font-medium tracking-wider text-ink-muted uppercase">Database / Queue</dt>
                        <dd class="mt-1 font-mono text-sm font-semibold text-ink">
                            {{ props.environment.db_connection }} / {{ props.environment.queue_connection }}
                        </dd>
                    </div>
                    <div class="rounded-2xl border border-rule bg-paper-muted p-4">
                        <dt class="text-xs font-medium tracking-wider text-ink-muted uppercase">Backup disks / Mailer</dt>
                        <dd class="mt-1 font-mono text-sm font-semibold text-ink">
                            {{ props.environment.backup_disks }} / {{ props.environment.mail_mailer }}
                        </dd>
                    </div>
                    <div class="rounded-2xl border border-rule bg-paper-muted p-4">
                        <dt class="text-xs font-medium tracking-wider text-ink-muted uppercase">HTTPS / proc_open</dt>
                        <dd class="mt-1 font-mono text-sm font-semibold text-ink">
                            {{ props.environment.is_https ? 'HTTPS' : 'HTTP' }} /
                            {{ props.environment.proc_open_available ? 'Available' : 'Disabled (PHP fallback active)' }}
                        </dd>
                    </div>
                </dl>
            </section>
        </div>
    </AppLayout>
</template>
