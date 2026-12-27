<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { useUnsavedChanges } from '@/composables/useUnsavedChanges';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, ref } from 'vue';

interface ProfileData {
    id: number;
    full_name: string;
    slug: string;
    headline: string;
    subheadline: string | null;
    short_bio: string | null;
    long_bio: string | null;
    city: string | null;
    country: string | null;
    public_email: string | null;
    phone: string | null;
    availability: string | null;
    portrait_url: string | null;
    portrait_alt: string;
}

const props = defineProps<{
    profile: ProfileData | null;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Profile', href: '/control/identity/profile' },
];

const form = useForm<{
    full_name: string;
    slug: string;
    headline: string;
    subheadline: string;
    short_bio: string;
    long_bio: string;
    city: string;
    country: string;
    public_email: string;
    phone: string;
    availability: string;
    portrait: File | null;
    portrait_alt: string;
    remove_portrait: boolean;
}>({
    full_name: props.profile?.full_name ?? '',
    slug: props.profile?.slug ?? '',
    headline: props.profile?.headline ?? '',
    subheadline: props.profile?.subheadline ?? '',
    short_bio: props.profile?.short_bio ?? '',
    long_bio: props.profile?.long_bio ?? '',
    city: props.profile?.city ?? '',
    country: props.profile?.country ?? '',
    public_email: props.profile?.public_email ?? '',
    phone: props.profile?.phone ?? '',
    availability: props.profile?.availability ?? '',
    portrait: null,
    portrait_alt: props.profile?.portrait_alt ?? '',
    remove_portrait: false,
});

const portraitPreviewUrl = ref<string | null>(null);
const slugChanged = computed(() => Boolean(props.profile?.slug && form.slug && form.slug !== props.profile.slug));

useUnsavedChanges(() => form.isDirty);

const onFileChange = (event: Event) => {
    const input = event.target as HTMLInputElement;
    form.portrait = input.files?.[0] ?? null;
    if (portraitPreviewUrl.value) {
        URL.revokeObjectURL(portraitPreviewUrl.value);
        portraitPreviewUrl.value = null;
    }
    if (form.portrait) {
        form.remove_portrait = false;
        portraitPreviewUrl.value = URL.createObjectURL(form.portrait);
    }
};

onBeforeUnmount(() => {
    if (portraitPreviewUrl.value) {
        URL.revokeObjectURL(portraitPreviewUrl.value);
    }
});

const submit = () => {
    form.post(route('control.profile.update'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.portrait = null;
            form.remove_portrait = false;
            if (portraitPreviewUrl.value) {
                URL.revokeObjectURL(portraitPreviewUrl.value);
                portraitPreviewUrl.value = null;
            }
        },
    });
};
</script>

<template>
    <Head title="Profile — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Profile" description="Master identity, headline, bios, location, availability, and portrait photo." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <form @submit.prevent="submit" class="space-y-8 rounded-2xl border border-rule bg-paper p-5 shadow-xs md:p-6">
                <section class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="full_name">Full name</Label>
                        <Input id="full_name" v-model="form.full_name" type="text" required />
                        <InputError :message="form.errors.full_name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="slug">Slug (optional, auto-generated)</Label>
                        <Input id="slug" v-model="form.slug" type="text" placeholder="auto-generated" />
                        <p v-if="slugChanged" class="text-xs font-medium text-destructive">
                            Changing your profile slug may break bookmarks or links referencing the old slug.
                        </p>
                        <InputError :message="form.errors.slug" />
                    </div>

                    <div class="grid gap-2 md:col-span-2">
                        <Label for="headline">Headline identity</Label>
                        <Input id="headline" v-model="form.headline" type="text" required />
                        <InputError :message="form.errors.headline" />
                    </div>

                    <div class="grid gap-2 md:col-span-2">
                        <Label for="subheadline">Sub-line</Label>
                        <Input id="subheadline" v-model="form.subheadline" type="text" />
                        <InputError :message="form.errors.subheadline" />
                    </div>
                </section>

                <section class="grid grid-cols-1 gap-4 border-t border-rule pt-6">
                    <div class="grid gap-2">
                        <Label for="short_bio">Short bio (~50 words)</Label>
                        <Textarea id="short_bio" v-model="form.short_bio" rows="3" />
                        <InputError :message="form.errors.short_bio" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="long_bio">Long bio (~250 words)</Label>
                        <Textarea id="long_bio" v-model="form.long_bio" rows="6" />
                        <InputError :message="form.errors.long_bio" />
                    </div>
                </section>

                <section class="grid grid-cols-1 gap-4 border-t border-rule pt-6 md:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="city">City</Label>
                        <Input id="city" v-model="form.city" type="text" />
                        <InputError :message="form.errors.city" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="country">Country</Label>
                        <Input id="country" v-model="form.country" type="text" />
                        <InputError :message="form.errors.country" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="public_email">Public email (optional)</Label>
                        <Input id="public_email" v-model="form.public_email" type="email" />
                        <InputError :message="form.errors.public_email" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="phone">Phone (optional — public only if filled)</Label>
                        <Input id="phone" v-model="form.phone" type="text" />
                        <InputError :message="form.errors.phone" />
                    </div>

                    <div class="grid gap-2 md:col-span-2">
                        <Label for="availability">Availability</Label>
                        <Input id="availability" v-model="form.availability" type="text" />
                        <InputError :message="form.errors.availability" />
                    </div>
                </section>

                <section class="space-y-4 border-t border-rule pt-6">
                    <h2 class="text-sm font-semibold text-ink">Portrait photo</h2>
                    <p class="text-xs text-ink-muted">JPEG, PNG, WebP, or AVIF up to 8 MB. SVG uploads are not allowed.</p>

                    <div
                        v-if="portraitPreviewUrl || props.profile?.portrait_url"
                        class="flex items-start gap-4 rounded-2xl border border-rule bg-paper-muted p-4"
                    >
                        <img
                            :src="portraitPreviewUrl || props.profile?.portrait_url || ''"
                            :alt="form.portrait_alt || props.profile?.portrait_alt || props.profile?.full_name || 'Portrait'"
                            class="h-24 w-24 rounded-2xl border border-rule object-cover"
                        />
                        <div class="flex flex-col gap-2">
                            <p class="text-xs text-ink-muted">{{ portraitPreviewUrl ? 'New portrait preview' : 'Current portrait' }}</p>
                            <label v-if="!portraitPreviewUrl && props.profile?.portrait_url" class="inline-flex items-center gap-2 text-xs text-ink">
                                <input v-model="form.remove_portrait" type="checkbox" class="h-4 w-4 rounded border-rule accent-primary" />
                                Remove current portrait
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="portrait">Upload new portrait</Label>
                            <input
                                id="portrait"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif"
                                class="text-sm text-ink"
                                @change="onFileChange"
                            />
                            <InputError :message="form.errors.portrait" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="portrait_alt">Alt text</Label>
                            <Input id="portrait_alt" v-model="form.portrait_alt" type="text" />
                            <InputError :message="form.errors.portrait_alt" />
                        </div>
                    </div>
                </section>

                <div class="flex justify-end border-t border-rule pt-4">
                    <Button type="submit" :disabled="form.processing">Save profile</Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
