<script setup lang="ts">
import ThemeToggle from '@/components/ThemeToggle.vue';
import { Breadcrumb, BreadcrumbItem, BreadcrumbLink, BreadcrumbList, BreadcrumbPage, BreadcrumbSeparator } from '@/components/ui/breadcrumb';
import { SidebarTrigger } from '@/components/ui/sidebar';
import type { BreadcrumbItemType } from '@/types';
import { ArrowUpRight } from 'lucide-vue-next';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItemType[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);
</script>

<template>
    <header class="sticky top-0 z-30 shrink-0 overflow-hidden border-b border-rule bg-paper/90 backdrop-blur-md md:rounded-t-3xl">
        <div class="grid h-[3px] w-full grid-cols-4" aria-hidden="true">
            <span class="bg-google-blue"></span>
            <span class="bg-google-red"></span>
            <span class="bg-google-yellow"></span>
            <span class="bg-google-green"></span>
        </div>

        <div class="flex h-14 items-center justify-between gap-3 px-4 md:px-6">
            <div class="flex min-w-0 items-center gap-2.5">
                <SidebarTrigger class="-ml-1 rounded-full hover:bg-surface-tonal" />
                <template v-if="breadcrumbs.length > 0">
                    <Breadcrumb>
                        <BreadcrumbList>
                            <template v-for="(item, index) in breadcrumbs" :key="index">
                                <BreadcrumbItem>
                                    <template v-if="index === breadcrumbs.length - 1">
                                        <BreadcrumbPage class="font-medium text-ink">{{ item.title }}</BreadcrumbPage>
                                    </template>
                                    <template v-else>
                                        <BreadcrumbLink :href="item.href" class="text-ink-muted hover:text-accent-hover">
                                            {{ item.title }}
                                        </BreadcrumbLink>
                                    </template>
                                </BreadcrumbItem>
                                <BreadcrumbSeparator v-if="index !== breadcrumbs.length - 1" />
                            </template>
                        </BreadcrumbList>
                    </Breadcrumb>
                </template>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <ThemeToggle />

                <a
                    href="/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full border border-rule bg-paper px-3.5 text-xs font-medium text-ink transition-colors hover:border-primary/40 hover:bg-accent-soft hover:text-accent-hover"
                >
                    <span class="hidden sm:inline">View live site</span>
                    <span class="sm:hidden">Site</span>
                    <ArrowUpRight class="h-3.5 w-3.5" aria-hidden="true" />
                </a>
            </div>
        </div>
    </header>
</template>
