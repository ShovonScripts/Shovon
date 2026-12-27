<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

interface SocialLinkRow {
    id: number;
    platform: string;
    url: string;
    sort_order: number;
    is_visible: boolean;
}

const props = defineProps<{
    hasProfile: boolean;
    links: SocialLinkRow[];
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Social links', href: '/control/identity/social-links' },
];

const form = useForm({
    platform: '',
    url: '',
    sort_order: 0,
    is_visible: true,
});

const addLink = () => {
    form.post(route('control.social-links.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const toggleVisibility = (link: SocialLinkRow) => {
    router.put(
        route('control.social-links.update', { socialLink: link.id }),
        {
            platform: link.platform,
            url: link.url,
            sort_order: link.sort_order,
            is_visible: !link.is_visible,
        },
        { preserveScroll: true },
    );
};

const deleteLink = (id: number) => {
    router.delete(route('control.social-links.destroy', { socialLink: id }), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Social links — Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto flex w-full max-w-4xl flex-col gap-6 p-4 md:p-6">
            <Heading title="Social links" description="External profile links ordered for public display." />

            <div v-if="props.status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ props.status }}
            </div>

            <div v-if="!props.hasProfile" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                Create your
                <Link href="/control/identity/profile" class="font-medium text-accent-hover underline underline-offset-4">profile</Link>
                first before adding social links.
            </div>

            <template v-else>
                <form @submit.prevent="addLink" class="grid grid-cols-1 gap-4 rounded-2xl border border-rule bg-paper shadow-xs p-5 md:grid-cols-12 md:items-end">
                    <div class="grid gap-2 md:col-span-3">
                        <Label for="platform">Platform</Label>
                        <Input id="platform" v-model="form.platform" type="text" placeholder="GitHub" required />
                        <InputError :message="form.errors.platform" />
                    </div>

                    <div class="grid gap-2 md:col-span-5">
                        <Label for="url">URL</Label>
                        <Input id="url" v-model="form.url" type="url" placeholder="https://example.com" required />
                        <InputError :message="form.errors.url" />
                    </div>

                    <div class="grid gap-2 md:col-span-2">
                        <Label for="sort_order">Order</Label>
                        <Input id="sort_order" v-model.number="form.sort_order" type="number" min="0" />
                        <InputError :message="form.errors.sort_order" />
                    </div>

                    <div class="md:col-span-2">
                        <Button type="submit" class="w-full" :disabled="form.processing">Add</Button>
                    </div>
                </form>

                <div v-if="props.links.length === 0" class="rounded-2xl border border-rule bg-paper-muted p-6 text-sm text-ink-muted">
                    No social links added yet.
                </div>

                <ul v-else class="divide-y divide-rule overflow-hidden rounded-2xl border border-rule bg-paper shadow-xs">
                    <li v-for="link in props.links" :key="link.id" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-ink">
                                {{ link.platform }}
                                <span v-if="!link.is_visible" class="ml-2 font-mono text-xs text-ink-muted">(hidden)</span>
                            </p>
                            <a
                                :href="link.url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="font-mono text-xs text-ink-muted underline underline-offset-4 hover:text-accent-hover"
                            >
                                {{ link.url }}
                            </a>
                        </div>

                        <div class="flex items-center gap-2">
                            <Button type="button" variant="outline" size="sm" @click="toggleVisibility(link)">
                                {{ link.is_visible ? 'Hide' : 'Show' }}
                            </Button>
                            <Button v-if="props.canDelete" type="button" variant="destructive" size="sm" @click="deleteLink(link.id)">
                                Delete
                            </Button>
                        </div>
                    </li>
                </ul>
            </template>
        </div>
    </AppLayout>
</template>
