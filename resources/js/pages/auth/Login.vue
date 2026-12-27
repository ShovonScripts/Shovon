<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { authenticateWithPasskey, isWebAuthnSupported } from '@/lib/webauthn';
import { Head, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff, KeyRound, LoaderCircle, Lock } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const showPassword = ref(false);
const passkeySupported = ref(false);
const passkeyBusy = ref(false);
const passkeyError = ref<string | null>(null);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

onMounted(() => {
    passkeySupported.value = isWebAuthnSupported();
});

const submit = () => {
    form.post(route('login.store'), {
        onFinish: () => form.reset('password'),
    });
};

const signInWithPasskey = async () => {
    passkeyBusy.value = true;
    passkeyError.value = null;
    try {
        const redirectUrl = await authenticateWithPasskey(form.remember);
        window.location.assign(redirectUrl);
    } catch (err) {
        passkeyError.value = err instanceof Error ? err.message : 'Unable to sign in with passkey.';
    } finally {
        passkeyBusy.value = false;
    }
};
</script>

<template>
    <AuthBase title="Sign in" description="Continue to Shovon Control Center">
        <Head title="Sign in — SHOVON" />

        <div
            v-if="status"
            class="mb-5 rounded-xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-center text-sm font-medium text-ink"
            role="status"
        >
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-5">
            <div class="grid gap-4">
                <div class="grid gap-1.5">
                    <Label for="email" class="text-xs font-semibold tracking-wider text-ink-muted uppercase"> Email address </Label>
                    <Input
                        id="email"
                        type="email"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="email"
                        v-model="form.email"
                        placeholder="you@example.com"
                        class="h-12 rounded-xl border-rule bg-paper px-4 text-base transition-all duration-200 focus-visible:border-primary focus-visible:ring-4 focus-visible:ring-primary/15 focus-visible:ring-offset-0 md:text-sm"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="grid gap-1.5">
                    <div class="flex items-center justify-between">
                        <Label for="password" class="text-xs font-semibold tracking-wider text-ink-muted uppercase"> Password </Label>
                        <TextLink
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-xs font-medium text-accent-hover no-underline hover:underline"
                            :tabindex="5"
                        >
                            Forgot password?
                        </TextLink>
                    </div>
                    <div class="relative">
                        <Input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            :tabindex="2"
                            autocomplete="current-password"
                            v-model="form.password"
                            placeholder="Enter your password"
                            class="h-12 rounded-xl border-rule bg-paper pr-11 pl-4 text-base transition-all duration-200 focus-visible:border-primary focus-visible:ring-4 focus-visible:ring-primary/15 focus-visible:ring-offset-0 md:text-sm"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            :aria-pressed="showPassword"
                            class="absolute inset-y-0 right-1 my-auto inline-flex h-9 w-9 items-center justify-center rounded-full text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink focus-visible:outline-2 focus-visible:outline-primary"
                        >
                            <EyeOff v-if="showPassword" class="h-4 w-4" aria-hidden="true" />
                            <Eye v-else class="h-4 w-4" aria-hidden="true" />
                        </button>
                    </div>
                    <InputError :message="form.errors.password" />
                </div>

                <div class="flex items-center justify-between pt-1">
                    <Label for="remember" class="flex cursor-pointer items-center gap-2.5 text-sm font-normal text-ink-muted select-none">
                        <Checkbox id="remember" v-model:checked="form.remember" :tabindex="3" />
                        <span>Keep me signed in</span>
                    </Label>
                </div>
            </div>

            <div class="pt-2">
                <Button
                    type="submit"
                    class="h-11 w-full rounded-full bg-primary px-6 text-sm font-semibold text-primary-foreground shadow-sm transition-all duration-200 hover:bg-accent-hover hover:shadow-md active:scale-[0.98]"
                    :tabindex="4"
                    :disabled="form.processing || passkeyBusy"
                >
                    <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                    <Lock v-else class="h-4 w-4" aria-hidden="true" />
                    <span>Sign in</span>
                </Button>
            </div>
        </form>

        <div v-if="passkeySupported" class="mt-6 space-y-4">
            <div class="relative flex items-center justify-center">
                <span class="w-full border-t border-rule"></span>
                <span class="bg-paper px-3 font-mono text-[11px] tracking-wider text-ink-muted uppercase">Or</span>
                <span class="w-full border-t border-rule"></span>
            </div>

            <div
                v-if="passkeyError"
                class="rounded-xl border border-destructive/40 bg-google-red-soft px-3.5 py-2.5 text-xs text-destructive"
                role="alert"
            >
                {{ passkeyError }}
            </div>

            <Button
                type="button"
                variant="outline"
                class="h-11 w-full rounded-full"
                :disabled="passkeyBusy || form.processing"
                @click="signInWithPasskey"
            >
                <LoaderCircle v-if="passkeyBusy" class="h-4 w-4 animate-spin" />
                <KeyRound v-else class="h-4 w-4" aria-hidden="true" />
                <span>Sign in with passkey</span>
            </Button>
        </div>
    </AuthBase>
</template>
