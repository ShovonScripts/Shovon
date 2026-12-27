<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { ExternalLink } from 'lucide-vue-next';

const props = defineProps<{
    now: {
        title: string;
        body_markdown: string;
        is_published: boolean;
        updated_at: string | null;
    };
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Now page', href: '/control/content/now' },
];

const form = useForm({
    title: props.now.title,
    body_markdown: props.now.body_markdown,
    is_published: props.now.is_published,
});

const submit = () => {
    form.put(route('control.now.update'), { preserveScroll: true });
};
</script>

<template>
    <Head title="Now page — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <Heading title="Now page" description="Share what you are currently focused on. Last-updated date updates automatically on save." />
                <a
                    v-if="props.now.is_published"
                    href="/now"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex h-9 items-center gap-1.5 rounded-full border border-rule bg-paper px-4 text-xs font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                >
                    <span>View /now</span>
                    <ExternalLink class="h-3.5 w-3.5" />
                </a>
            </div>

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <form class="max-w-3xl space-y-4 rounded-2xl border border-rule bg-paper shadow-xs p-5" @submit.prevent="submit">
                <div class="space-y-1.5">
                    <Label for="now-title">Heading</Label>
                    <Input id="now-title" v-model="form.title" type="text" required />
                    <InputError :message="form.errors.title" />
                </div>

                <div class="space-y-1.5">
                    <Label for="now-body">Markdown content</Label>
                    <textarea
                        id="now-body"
                        v-model="form.body_markdown"
                        rows="10"
                        required
                        class="w-full rounded-xl border border-rule bg-paper p-3.5 font-mono text-xs text-ink transition-all focus:border-primary focus:ring-4 focus:ring-primary/15 focus:outline-none"
                    />
                    <InputError :message="form.errors.body_markdown" />
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.is_published" type="checkbox" class="h-4 w-4 rounded border-rule text-primary focus:ring-primary/30" />
                    <span>Publish /now publicly</span>
                </label>

                <p v-if="props.now.updated_at" class="font-mono text-xs text-muted-foreground">Last updated: {{ props.now.updated_at }}</p>

                <Button type="submit" :disabled="form.processing">Save Now page</Button>
            </form>
        </div>
    </AppLayout>
</template>
