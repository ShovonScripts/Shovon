<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const useRecoveryCode = ref(false);

const form = useForm({
    code: '',
    recovery_code: '',
});

const title = computed(() => (useRecoveryCode.value ? 'Recovery code' : 'Two-factor authentication'));
const description = computed(() =>
    useRecoveryCode.value
        ? 'Enter one of your emergency recovery codes to access your account.'
        : 'Enter the 6-digit authentication code from your authenticator app.',
);

const toggleMode = () => {
    useRecoveryCode.value = !useRecoveryCode.value;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    form.post(route('two-factor.login.store'), {
        onFinish: () => {
            form.reset('code', 'recovery_code');
        },
    });
};
</script>

<template>
    <AuthBase :title="title" :description="description">
        <Head title="Two-factor challenge" />

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div v-if="!useRecoveryCode" class="grid gap-2">
                <Label for="code">Authentication code</Label>
                <Input id="code" v-model="form.code" type="text" inputmode="numeric" autocomplete="one-time-code" autofocus placeholder="000000" />
                <InputError :message="form.errors.code" />
            </div>

            <div v-else class="grid gap-2">
                <Label for="recovery_code">Recovery code</Label>
                <Input id="recovery_code" v-model="form.recovery_code" type="text" autocomplete="one-time-code" autofocus placeholder="xxxxx-xxxxx" />
                <InputError :message="form.errors.recovery_code" />
            </div>

            <Button type="submit" class="w-full" :disabled="form.processing">
                <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                Verify
            </Button>

            <button
                type="button"
                class="text-center text-sm text-muted-foreground underline underline-offset-4 transition-colors hover:text-foreground"
                @click="toggleMode"
            >
                {{ useRecoveryCode ? 'Use an authentication code instead' : 'Use a recovery code instead' }}
            </button>
        </form>
    </AuthBase>
</template>
