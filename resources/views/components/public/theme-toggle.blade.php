@props([
    'compact' => false,
])

<button
    type="button"
    x-data
    @click="$store.theme.toggle()"
    :aria-pressed="$store.theme.isDark.toString()"
    :aria-label="$store.theme.isDark ? 'Switch to light mode' : 'Switch to dark mode'"
    :title="$store.theme.isDark ? 'Switch to light mode' : 'Switch to dark mode'"
    {{ $attributes->merge([
        'class' => 'group inline-flex min-h-[44px] items-center gap-2 rounded-full border border-rule bg-paper-muted px-2.5 py-1.5 font-sans text-xs font-medium text-ink shadow-xs transition-all duration-300 ease-[cubic-bezier(0.2,0,0,1)] hover:border-accent/40 hover:bg-surface-tonal active:scale-[0.95] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
    ]) }}
>
    <span
        class="relative flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-full transition-colors duration-300"
        :class="$store.theme.isDark ? 'bg-accent-soft text-accent-hover' : 'bg-google-yellow-soft text-ink'"
        aria-hidden="true"
    >
        {{-- Sun icon (Light mode) --}}
        <svg
            class="absolute h-4 w-4 transition-all duration-400 ease-[cubic-bezier(0.2,0,0,1)]"
            :class="$store.theme.isDark ? 'rotate-90 scale-0 opacity-0' : 'rotate-0 scale-100 opacity-100'"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2" />
            <path d="M12 20v2" />
            <path d="m4.93 4.93 1.41 1.41" />
            <path d="m17.66 17.66 1.41 1.41" />
            <path d="M2 12h2" />
            <path d="M20 12h2" />
            <path d="m6.34 17.66-1.41 1.41" />
            <path d="m19.07 4.93-1.41 1.41" />
        </svg>

        {{-- Moon icon (Dark mode) --}}
        <svg
            class="absolute h-4 w-4 transition-all duration-400 ease-[cubic-bezier(0.2,0,0,1)]"
            :class="$store.theme.isDark ? 'rotate-0 scale-100 opacity-100' : '-rotate-90 scale-0 opacity-0'"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
        </svg>
    </span>

    @if (! $compact)
        <span class="hidden pr-1 sm:inline-block" x-text="$store.theme.isDark ? 'Dark' : 'Light'">Light</span>
    @endif
</button>
