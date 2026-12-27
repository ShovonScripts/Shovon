<script setup lang="ts">
import ThemeToggle from '@/components/ThemeToggle.vue';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative flex min-h-svh flex-col items-center justify-center overflow-hidden bg-paper-muted px-4 py-10 sm:px-6 md:p-10"
        style="
            background-image:
                radial-gradient(40rem 24rem at 15% 10%, color-mix(in srgb, var(--color-google-blue) 8%, transparent), transparent 65%),
                radial-gradient(34rem 22rem at 88% 88%, color-mix(in srgb, var(--color-google-green) 6%, transparent), transparent 65%);
        "
    >
        <div class="fixed top-4 right-4 z-30">
            <ThemeToggle />
        </div>
        <div class="w-full max-w-[440px] animate-in duration-300 fade-in slide-in-from-bottom-2">
            <div class="overflow-hidden rounded-[28px] border border-rule bg-paper shadow-md">
                <div class="grid h-[3px] w-full grid-cols-4" aria-hidden="true">
                    <span class="bg-google-blue"></span>
                    <span class="bg-google-red"></span>
                    <span class="bg-google-yellow"></span>
                    <span class="bg-google-green"></span>
                </div>

                <div class="p-7 sm:p-10">
                    <div class="flex flex-col items-center text-center">
                        <a
                            href="/"
                            class="group inline-flex min-h-[44px] items-center gap-2.5 rounded-full px-3 transition-colors duration-200 hover:bg-surface-tonal"
                        >
                            <span class="inline-flex items-center gap-1" aria-hidden="true">
                                <span
                                    class="h-2.5 w-2.5 rounded-full bg-google-blue transition-transform duration-200 group-hover:-translate-y-0.5"
                                ></span>
                                <span
                                    class="h-2.5 w-2.5 rounded-full bg-google-red transition-transform delay-75 duration-200 group-hover:-translate-y-0.5"
                                ></span>
                                <span
                                    class="h-2.5 w-2.5 rounded-full bg-google-yellow transition-transform delay-100 duration-200 group-hover:-translate-y-0.5"
                                ></span>
                                <span
                                    class="h-2.5 w-2.5 rounded-full bg-google-green transition-transform delay-150 duration-200 group-hover:-translate-y-0.5"
                                ></span>
                            </span>
                            <span class="font-display text-lg font-bold tracking-tight text-ink">SHOVON</span>
                        </a>

                        <h1 class="mt-4 font-display text-2xl font-bold tracking-tight text-ink sm:text-[26px]">
                            {{ title }}
                        </h1>
                        <p v-if="description" class="mt-2 max-w-xs text-sm leading-relaxed text-ink-muted">
                            {{ description }}
                        </p>
                    </div>

                    <div class="mt-8">
                        <slot />
                    </div>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 px-2 text-xs text-ink-muted">
                <span>Shovon Control Center</span>
                <a href="/" class="font-medium text-accent-hover transition-colors hover:underline"> &larr; Return to website </a>
            </div>
        </div>
    </div>
</template>
