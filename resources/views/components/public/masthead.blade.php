@props([
    'items' => [],
    'brand' => 'SHOVON',
    'logo' => null,
    'logoDark' => null,
])

<header
    data-google-header
    data-scrolled="false"
    class="print-hidden google-header sticky top-0 z-40 border-b border-rule"
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    @click.outside="open = false"
>
    <div class="grid h-[3px] w-full grid-cols-4" aria-hidden="true">
        <span class="bg-google-blue"></span>
        <span class="bg-google-red"></span>
        <span class="bg-google-yellow"></span>
        <span class="bg-google-green"></span>
    </div>

    <div class="editorial-container">
        <div class="flex min-h-[68px] items-center justify-between gap-4 py-2.5">
            <a
                href="{{ route('home') }}"
                class="group inline-flex min-h-[44px] shrink-0 items-center gap-2.5 rounded-full px-2 -ml-2 transition-colors duration-200 hover:bg-surface-tonal"
            >
                @if ($logo || $logoDark)
                    @if ($logo && $logoDark)
                        <img
                            src="{{ $logo }}"
                            alt="{{ $brand }}"
                            class="block h-8 w-auto max-w-[180px] object-contain dark:hidden"
                            decoding="async"
                        />
                        <img
                            src="{{ $logoDark }}"
                            alt="{{ $brand }}"
                            class="hidden h-8 w-auto max-w-[180px] object-contain dark:block"
                            decoding="async"
                        />
                    @else
                        <img
                            src="{{ $logo ?? $logoDark }}"
                            alt="{{ $brand }}"
                            class="h-8 w-auto max-w-[180px] object-contain"
                            decoding="async"
                        />
                    @endif
                @else
                    <span class="google-dot-cluster inline-flex items-center gap-1" aria-hidden="true">
                        <span class="h-2.5 w-2.5 rounded-full bg-google-blue"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-google-red"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-google-yellow"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-google-green"></span>
                    </span>
                    <span class="font-display text-xl font-bold tracking-tight text-ink">
                        {{ $brand }}
                    </span>
                @endif
            </a>

            <div class="flex items-center gap-2 lg:gap-3">
                @if (! empty($items))
                    <nav aria-label="Primary navigation" class="hidden lg:block">
                        <ul class="flex items-center gap-1">
                            @foreach ($items as $item)
                                @php
                                    $active = $item['active'] ?? false;
                                @endphp
                                <li>
                                    <a
                                        href="{{ $item['href'] }}"
                                        @if ($active) aria-current="page" @endif
                                        @if (! empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif
                                        class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full px-4 font-sans text-sm font-medium {{ $active ? 'bg-accent-soft font-semibold text-accent-hover' : 'text-ink-muted hover:bg-surface-tonal hover:text-ink' }}"
                                    >
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                @endif

                <x-public.theme-toggle />

                @if (! empty($items))
                    <button
                        type="button"
                        class="google-pill-interactive inline-flex h-[44px] w-[44px] shrink-0 items-center justify-center rounded-full border border-rule bg-paper text-ink hover:bg-surface-tonal lg:hidden"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-primary-nav"
                        aria-label="Toggle navigation menu"
                    >
                        <svg
                            x-show="!open"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                        <svg
                            x-cloak
                            x-show="open"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                @endif
            </div>
        </div>

        @if (! empty($items))
            <nav
                id="mobile-primary-nav"
                aria-label="Mobile navigation"
                x-cloak
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-2"
                class="border-t border-rule py-3 lg:hidden"
            >
                <ul class="flex flex-col gap-1">
                    @foreach ($items as $item)
                        @php
                            $active = $item['active'] ?? false;
                        @endphp
                        <li>
                            <a
                                href="{{ $item['href'] }}"
                                @if ($active) aria-current="page" @endif
                                @if (! empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif
                                class="google-pill-interactive flex min-h-[44px] items-center rounded-full px-4 font-sans text-sm font-medium {{ $active ? 'bg-accent-soft font-semibold text-accent-hover' : 'text-ink hover:bg-surface-tonal' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <noscript>
                <nav aria-label="Primary navigation (no script)" class="border-t border-rule py-2 lg:hidden">
                    <ul class="flex flex-wrap gap-1.5">
                        @foreach ($items as $item)
                            <li>
                                <a
                                    href="{{ $item['href'] }}"
                                    @if (! empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif
                                    class="inline-flex min-h-[44px] items-center rounded-full px-3.5 font-sans text-sm font-medium text-ink hover:bg-surface-tonal"
                                >
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </noscript>
        @endif
    </div>
</header>
