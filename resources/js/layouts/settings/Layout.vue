<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profile',
        href: '/settings/profile',
    },
    {
        title: 'Password',
        href: '/settings/password',
    },
    {
        title: 'Security',
        href: '/settings/security',
    },
    {
        title: 'Appearance',
        href: '/settings/appearance',
    },
];

const page = usePage();
const currentPath = computed(() => page.url.split('?')[0]);
</script>

<template>
    <div class="mx-auto w-full max-w-5xl p-4 md:p-6">
        <Heading title="Settings" description="Manage your profile and account security" />
        <Separator class="my-5 bg-rule" />

        <div class="mt-4 flex flex-col gap-6 lg:flex-row lg:gap-10">
            <aside class="w-full lg:w-52">
                <nav class="flex flex-row flex-wrap gap-1.5 lg:flex-col">
                    <Button
                        v-for="item in sidebarNavItems"
                        :key="item.href"
                        variant="ghost"
                        :class="[
                            'justify-start rounded-full px-4',
                            currentPath === item.href
                                ? 'bg-accent-soft font-semibold text-accent-hover hover:bg-accent-soft hover:text-accent-hover'
                                : 'text-ink-muted hover:bg-surface-tonal hover:text-ink',
                        ]"
                        as-child
                    >
                        <Link :href="item.href">
                            {{ item.title }}
                        </Link>
                    </Button>
                </nav>
            </aside>

            <Separator class="lg:hidden" />

            <div class="flex-1">
                <section class="rounded-2xl border border-rule bg-paper p-6 shadow-xs">
                    <div class="max-w-xl space-y-10">
                        <slot />
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
