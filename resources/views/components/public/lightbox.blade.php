@props([
    'items' => [],
])

<div
    x-data="{
        open: false,
        index: 0,
        items: {{ \Illuminate\Support\Js::from($items) }},
        show(i) {
            if (!this.items.length) return;
            this.index = i;
            this.open = true;
        },
        prev() {
            if (!this.items.length) return;
            this.index = (this.index - 1 + this.items.length) % this.items.length;
        },
        next() {
            if (!this.items.length) return;
            this.index = (this.index + 1) % this.items.length;
        },
    }"
    @keydown.escape.window="open = false"
    @keydown.arrow-left.window="if (open) prev()"
    @keydown.arrow-right.window="if (open) next()"
>
    {{ $slot }}

    <div
        x-cloak
        x-show="open"
        x-transition.opacity.duration.200ms
        role="dialog"
        aria-modal="true"
        :aria-label="items[index]?.alt || 'Image viewer'"
        class="fixed inset-0 z-50 flex items-center justify-center bg-ink/85 p-4 backdrop-blur-xs md:p-8"
        @click.self="open = false"
    >
        <div class="relative flex max-h-full w-full max-w-5xl flex-col overflow-hidden rounded-3xl border border-rule bg-paper shadow-2xl">
            <div class="flex items-center justify-between gap-4 border-b border-rule bg-paper-muted px-5 py-3">
                <p class="truncate font-sans text-sm font-medium text-ink" x-text="items[index]?.alt || 'Image preview'"></p>
                <div class="flex shrink-0 items-center gap-2">
                    <span x-show="items.length > 1" class="font-mono text-xs text-ink-muted" x-text="`${index + 1} / ${items.length}`"></span>
                    <button
                        type="button"
                        @click="open = false"
                        aria-label="Close image viewer"
                        class="google-pill-interactive inline-flex h-[44px] w-[44px] items-center justify-center rounded-full border border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="relative flex min-h-0 flex-1 items-center justify-center bg-paper-muted p-4 md:p-6">
                <template x-if="items[index]">
                    <img
                        :src="items[index].webp_url || items[index].url"
                        :alt="items[index].alt"
                        class="max-h-[72vh] w-auto max-w-full rounded-2xl object-contain"
                    />
                </template>
            </div>

            <div x-show="items.length > 1" class="flex items-center justify-between gap-3 border-t border-rule bg-paper px-5 py-3">
                <button
                    type="button"
                    @click="prev()"
                    class="google-pill-interactive inline-flex min-h-[44px] items-center gap-2 rounded-full border border-rule bg-paper px-5 font-sans text-sm font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                >
                    &larr; Previous
                </button>
                <button
                    type="button"
                    @click="next()"
                    class="google-pill-interactive inline-flex min-h-[44px] items-center gap-2 rounded-full border border-rule bg-paper px-5 font-sans text-sm font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                >
                    Next &rarr;
                </button>
            </div>
        </div>
    </div>
</div>
