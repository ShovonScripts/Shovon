@props([
    'items' => [],
])

<header class="border-b-2 border-ink bg-paper" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
    <div class="editorial-container">
        <div class="flex min-h-[68px] items-center justify-between gap-4 py-3">
            <a
                href="{{ route('home') }}"
                class="inline-flex min-h-[44px] shrink-0 items-center font-display text-2xl font-bold tracking-tight text-ink transition-colors duration-150 hover:text-accent"
            >
                SHOVON
            </a>

            @if (! empty($items))
                <nav aria-label="Primary navigation" class="hidden lg:block">
                    <ul class="flex items-center gap-5 xl:gap-6">
                        @foreach ($items as $item)
                            @php
                                $active = $item['active'] ?? false;
                            @endphp
                            <li>
                                <a
                                    href="{{ $item['href'] }}"
                                    @if ($active) aria-current="page" @endif
                                    class="inline-flex min-h-[44px] items-center border-b-2 font-sans text-sm font-medium transition-colors duration-150 {{ $active ? 'border-accent text-ink' : 'border-transparent text-ink-muted hover:border-accent hover:text-ink' }}"
                                >
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <button
                    type="button"
                    class="inline-flex h-[44px] w-[44px] shrink-0 items-center justify-center border border-rule bg-paper text-ink transition-colors duration-150 hover:border-ink lg:hidden"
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
                        stroke-width="1.75"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="square" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg
                        x-cloak
                        x-show="open"
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.75"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="square" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            @endif
        </div>

        @if (! empty($items))
            <nav
                id="mobile-primary-nav"
                aria-label="Mobile navigation"
                x-cloak
                x-show="open"
                class="border-t border-rule py-3 lg:hidden"
            >
                <ul class="flex flex-col">
                    @foreach ($items as $item)
                        @php
                            $active = $item['active'] ?? false;
                        @endphp
                        <li>
                            <a
                                href="{{ $item['href'] }}"
                                @if ($active) aria-current="page" @endif
                                class="flex min-h-[44px] items-center border-b border-rule px-1 font-sans text-sm font-medium transition-colors duration-150 last:border-b-0 {{ $active ? 'text-accent' : 'text-ink hover:text-accent' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <noscript>
                <nav aria-label="Primary navigation (no script)" class="border-t border-rule py-2 lg:hidden">
                    <ul class="flex flex-wrap gap-x-5 gap-y-1">
                        @foreach ($items as $item)
                            <li>
                                <a
                                    href="{{ $item['href'] }}"
                                    class="inline-flex min-h-[44px] items-center font-sans text-sm font-medium text-ink underline decoration-rule underline-offset-4 hover:decoration-accent"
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
