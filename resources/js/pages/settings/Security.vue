<script setup lang="ts">
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface PasskeySummary {
    id: number;
    name: string;
    last_used_at: string | null;
    created_at: string | null;
}

interface SessionSummary {
    id: string;
    ip_address: string | null;
    user_agent: string | null;
    is_current_device: boolean;
    last_active: string;
}

const props = defineProps<{
    twoFactorEnabled: boolean;
    twoFactorPending: boolean;
    passkeys: PasskeySummary[];
    sessions: SessionSummary[];
    mfaRequiredNotice: boolean;
    status?: string | null;
}>();

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Security settings',
        href: '/settings/security',
    },
];

const qrCodeSvg = ref<string | null>(null);
const setupKey = ref<string | null>(null);
const recoveryCodes = ref<string[]>([]);
const actionError = ref<string | null>(null);
const loadingSetup = ref(false);

const confirmForm = useForm({
    code: '',
});

const logoutSessionsForm = useForm({
    password: '',
});

const qrCodeDataUrl = computed(() => (qrCodeSvg.value ? `data:image/svg+xml;charset=utf-8,${encodeURIComponent(qrCodeSvg.value)}` : null));

const fetchJson = async (url: string) => {
    const response = await fetch(url, {
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
    });

    if (response.status === 423) {
        router.visit(route('password.confirm'));
        return null;
    }

    if (!response.ok) {
        throw new Error('Request failed. Please confirm your password and try again.');
    }

    return response.json();
};

const loadSetupData = async () => {
    loadingSetup.value = true;
    actionError.value = null;

    try {
        const [qrData, keyData] = await Promise.all([fetchJson(route('two-factor.qr-code')), fetchJson(route('two-factor.secret-key'))]);
        if (qrData) {
            qrCodeSvg.value = qrData.svg;
        }
        if (keyData) {
            setupKey.value = keyData.secretKey;
        }
    } catch (err) {
        actionError.value = err instanceof Error ? err.message : 'Unable to load two-factor setup details.';
    } finally {
        loadingSetup.value = false;
    }
};

const enableTwoFactor = () => {
    actionError.value = null;
    router.post(
        route('two-factor.enable'),
        {},
        {
            preserveScroll: true,
            onSuccess: () => loadSetupData(),
        },
    );
};

const confirmTwoFactor = () => {
    confirmForm.post(route('two-factor.confirm'), {
        preserveScroll: true,
        onSuccess: async () => {
            confirmForm.reset();
            qrCodeSvg.value = null;
            setupKey.value = null;
            await loadRecoveryCodes();
        },
    });
};

const loadRecoveryCodes = async () => {
    actionError.value = null;

    try {
        const data = await fetchJson(route('two-factor.recovery-codes'));
        if (Array.isArray(data)) {
            recoveryCodes.value = data;
        }
    } catch (err) {
        actionError.value = err instanceof Error ? err.message : 'Unable to load recovery codes.';
    }
};

const regenerateRecoveryCodes = () => {
    router.post(
        route('two-factor.regenerate-recovery-codes'),
        {},
        {
            preserveScroll: true,
            onSuccess: () => loadRecoveryCodes(),
        },
    );
};

const disableTwoFactor = () => {
    router.delete(route('two-factor.disable'), {
        preserveScroll: true,
        onSuccess: () => {
            qrCodeSvg.value = null;
            setupKey.value = null;
            recoveryCodes.value = [];
        },
    });
};

const deletePasskey = (id: number) => {
    router.delete(route('passkey.destroy', { passkey: id }), {
        preserveScroll: true,
    });
};

const revokeOtherSessions = () => {
    logoutSessionsForm.delete(route('security.sessions.destroy'), {
        preserveScroll: true,
        onSuccess: () => logoutSessionsForm.reset(),
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Security settings" />

        <SettingsLayout>
            <div class="space-y-10">
                <div v-if="props.mfaRequiredNotice" class="rounded-2xl border border-destructive/40 bg-google-red-soft p-4 text-sm text-ink" role="alert">
                    <p class="font-semibold text-destructive">Multi-factor authentication required</p>
                    <p class="mt-1 text-ink-muted">
                        Enable confirmed two-factor authentication (TOTP) or register a passkey before accessing Control Center.
                    </p>
                </div>

                <div v-if="props.status" class="border border-rule bg-paper-muted p-3 text-sm text-ink">
                    {{ props.status }}
                </div>

                <div v-if="actionError" class="rounded-2xl border border-destructive/40 bg-google-red-soft p-3 text-sm text-destructive" role="alert">
                    {{ actionError }}
                </div>

                <!-- Two-Factor Authentication -->
                <section class="space-y-4">
                    <HeadingSmall title="Two-factor authentication" description="Add authenticator-app (TOTP) protection to your account." />

                    <p class="text-sm text-muted-foreground">
                        Status:
                        <span class="font-medium text-foreground">
                            {{ props.twoFactorEnabled ? 'Enabled' : props.twoFactorPending ? 'Pending confirmation' : 'Not enabled' }}
                        </span>
                    </p>

                    <div v-if="!props.twoFactorEnabled && !props.twoFactorPending">
                        <Button type="button" @click="enableTwoFactor">Enable two-factor authentication</Button>
                    </div>

                    <div v-else-if="props.twoFactorPending" class="space-y-4 border border-rule bg-paper-muted p-4">
                        <p class="text-sm text-foreground">
                            Scan the QR code with your authenticator app and enter the 6-digit code to confirm setup.
                        </p>

                        <Button v-if="!qrCodeDataUrl" type="button" variant="secondary" :disabled="loadingSetup" @click="loadSetupData">
                            {{ loadingSetup ? 'Loading...' : 'Show setup QR code' }}
                        </Button>

                        <div v-if="qrCodeDataUrl" class="space-y-3">
                            <div class="inline-block border border-rule bg-paper p-2">
                                <img :src="qrCodeDataUrl" alt="Two-factor authentication QR code" class="h-48 w-48" />
                            </div>
                            <p v-if="setupKey" class="font-mono text-xs text-muted-foreground">
                                Setup key: <span class="text-foreground">{{ setupKey }}</span>
                            </p>
                        </div>

                        <form @submit.prevent="confirmTwoFactor" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                            <div class="grid flex-1 gap-2">
                                <Label for="two_factor_code">Confirmation code</Label>
                                <Input
                                    id="two_factor_code"
                                    v-model="confirmForm.code"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="one-time-code"
                                    placeholder="000000"
                                />
                                <InputError :message="confirmForm.errors.code" />
                            </div>
                            <Button type="submit" :disabled="confirmForm.processing">Confirm</Button>
                        </form>

                        <Button type="button" variant="outline" @click="disableTwoFactor">Cancel setup</Button>
                    </div>

                    <div v-else class="space-y-4">
                        <div class="flex flex-wrap gap-2">
                            <Button type="button" variant="secondary" @click="loadRecoveryCodes">Show recovery codes</Button>
                            <Button type="button" variant="secondary" @click="regenerateRecoveryCodes">Regenerate codes</Button>
                            <Button type="button" variant="destructive" @click="disableTwoFactor">Disable 2FA</Button>
                        </div>

                        <div v-if="recoveryCodes.length > 0" class="border border-rule bg-paper-muted p-4">
                            <p class="mb-2 text-xs font-medium text-muted-foreground">
                                Store these recovery codes in a secure password manager. Each code can be used once.
                            </p>
                            <ul class="grid grid-cols-1 gap-1 font-mono text-sm sm:grid-cols-2">
                                <li v-for="code in recoveryCodes" :key="code">{{ code }}</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Passkeys -->
                <section class="space-y-4 border-t border-rule pt-8">
                    <HeadingSmall title="Passkeys" description="Manage registered WebAuthn passkeys linked to your account." />

                    <div v-if="props.passkeys.length === 0" class="border border-rule bg-paper-muted p-4 text-sm text-muted-foreground">
                        No passkeys registered yet.
                    </div>

                    <ul v-else class="divide-y divide-rule border border-rule">
                        <li v-for="passkey in props.passkeys" :key="passkey.id" class="flex items-center justify-between gap-4 p-4">
                            <div>
                                <p class="text-sm font-medium text-foreground">{{ passkey.name }}</p>
                                <p class="font-mono text-xs text-muted-foreground">
                                    {{ passkey.last_used_at ? `Last used: ${passkey.last_used_at}` : 'Never used' }}
                                </p>
                            </div>
                            <Button type="button" variant="outline" size="sm" @click="deletePasskey(passkey.id)">Remove</Button>
                        </li>
                    </ul>
                </section>

                <!-- Active Browser Sessions -->
                <section class="space-y-4 border-t border-rule pt-8">
                    <HeadingSmall title="Browser sessions" description="Review active sessions and sign out other browsers or devices." />

                    <div v-if="props.sessions.length === 0" class="border border-rule bg-paper-muted p-4 text-sm text-muted-foreground">
                        No database session records available for the current driver.
                    </div>

                    <ul v-else class="divide-y divide-rule border border-rule">
                        <li
                            v-for="session in props.sessions"
                            :key="session.id"
                            class="flex flex-col gap-1 p-4 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div>
                                <p class="text-sm font-medium text-foreground">
                                    {{ session.user_agent || 'Unknown device' }}
                                </p>
                                <p class="font-mono text-xs text-muted-foreground">
                                    {{ session.ip_address || 'Unknown IP' }} ·
                                    <span v-if="session.is_current_device" class="font-semibold text-accent-hover">This device</span>
                                    <span v-else>Last active {{ session.last_active }}</span>
                                </p>
                            </div>
                        </li>
                    </ul>

                    <form @submit.prevent="revokeOtherSessions" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                        <div class="grid flex-1 gap-2">
                            <Label for="sessions_password">Current password</Label>
                            <Input
                                id="sessions_password"
                                v-model="logoutSessionsForm.password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Enter password to confirm"
                            />
                            <InputError :message="logoutSessionsForm.errors.password" />
                        </div>
                        <Button type="submit" variant="secondary" :disabled="logoutSessionsForm.processing"> Sign out other sessions </Button>
                    </form>
                </section>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
