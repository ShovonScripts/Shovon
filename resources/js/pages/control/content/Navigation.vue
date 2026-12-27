<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import ConfirmDialog from '@/components/control/ConfirmDialog.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

interface NavRow {
    id: number;
    location: 'header' | 'footer';
    label: string;
    url: string | null;
    is_enabled: boolean;
    sort_order: number;
}

const props = defineProps<{
    items: NavRow[];
    canDelete: boolean;
    status?: string | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Control Center', href: '/control' },
    { title: 'Navigation', href: '/control/content/navigation' },
];

const form = useForm({
    location: 'header',
    label: '',
    url: '',
    sort_order: 0,
});

const add = () => {
    form.post(route('control.navigation.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset('label', 'url'),
    });
};

const toggle = (item: NavRow) => {
    router.put(route('control.navigation.update', { navigationItem: item.id }), { is_enabled: !item.is_enabled }, { preserveScroll: true });
};

const confirmTarget = ref<NavRow | null>(null);

const confirmRemove = () => {
    if (!confirmTarget.value) return;
    const item = confirmTarget.value;
    confirmTarget.value = null;
    router.delete(route('control.navigation.destroy', { navigationItem: item.id }), { preserveScroll: true });
};
</script>

<template>
    <Head title="Navigation — Shovon Control Center" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <Heading title="Navigation" description="Manage custom header and footer navigation links." />

            <div v-if="status" class="rounded-2xl border border-google-green/30 bg-google-green-soft px-4 py-3 text-sm font-medium text-ink">
                {{ status }}
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="space-y-3 lg:col-span-7">
                    <div
                        v-if="items.length === 0"
                        class="rounded-2xl border border-dashed border-rule bg-paper-muted/60 p-6 text-center text-sm text-muted-foreground"
                    >
                        No custom navigation links yet. The site uses automatic links for pages with published content.
                    </div>
                    <div
                        v-for="item in items"
                        :key="item.id"
                        class="flex items-center justify-between gap-4 rounded-2xl border border-rule bg-paper p-4 shadow-xs"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold">
                                {{ item.label }}
                                <span
                                    class="ml-1.5 rounded-full border border-rule bg-paper-muted px-2.5 py-0.5 font-mono text-[10px] text-muted-foreground uppercase"
                                >
                                    {{ item.location }}
                                </span>
                            </p>
                            <p class="font-mono text-xs text-muted-foreground">{{ item.url }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-1.5">
                            <Button type="button" variant="outline" size="sm" @click="toggle(item)">
                                {{ item.is_enabled ? 'Hide' : 'Show' }}
                            </Button>
                            <Button v-if="props.canDelete" type="button" variant="outline" size="icon" @click="confirmTarget = item">
                                <Trash2 class="h-3.5 w-3.5" />
                            </Button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <form class="space-y-3 rounded-2xl border border-rule bg-paper p-5 shadow-xs" @submit.prevent="add">
                        <h2 class="text-sm font-semibold">Add link</h2>
                        <div class="space-y-1">
                            <Label for="nav-loc" class="text-xs">Location</Label>
                            <Select id="nav-loc" v-model="form.location">
                                <option value="header">Header</option>
                                <option value="footer">Footer</option>
                            </Select>
                        </div>
                        <div class="space-y-1">
                            <Label for="nav-label" class="text-xs">Label</Label>
                            <Input id="nav-label" v-model="form.label" type="text" required />
                            <InputError :message="form.errors.label" />
                        </div>
                        <div class="space-y-1">
                            <Label for="nav-url" class="text-xs">URL or path</Label>
                            <Input id="nav-url" v-model="form.url" type="text" placeholder="/now or https://..." required />
                            <InputError :message="form.errors.url" />
                        </div>
                        <Button type="submit" class="w-full" :disabled="form.processing">
                            <Plus class="mr-2 h-4 w-4" />
                            Add link
                        </Button>
                    </form>
                </div>
            </div>
            <ConfirmDialog
                :open="confirmTarget !== null"
                title="Delete navigation item"
                :description="confirmTarget ? `Remove '${confirmTarget.label}' from navigation?` : ''"
                confirm-label="Delete"
                @update:open="if (!$event) confirmTarget = null;"
                @confirm="confirmRemove"
            />
        </div>
    </AppLayout>
</template>
