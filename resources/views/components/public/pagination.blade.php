@props([
    'currentPage' => 1,
    'lastPage' => 1,
    'prevUrl' => null,
    'nextUrl' => null,
    'pages' => [],
])

@if ($lastPage > 1 || ! empty($pages))
    <nav aria-label="Pagination" {{ $attributes->merge(['class' => 'flex flex-wrap items-center justify-between gap-4 border-t border-rule pt-6']) }}>
        <div>
            @if ($prevUrl)
                <a
                    href="{{ $prevUrl }}"
                    rel="prev"
                    class="inline-flex min-h-[44px] items-center border border-rule bg-paper px-4 font-sans text-sm font-medium text-ink transition-colors duration-150 hover:border-ink hover:text-accent"
                >
                    &larr; Previous
                </a>
            @else
                <span class="inline-flex min-h-[44px] items-center border border-rule bg-paper-muted px-4 font-sans text-sm text-ink-muted">
                    &larr; Previous
                </span>
            @endif
        </div>

        @if (! empty($pages))
            <ul class="flex flex-wrap items-center gap-1">
                @foreach ($pages as $page)
                    @php
                        $number = $page['number'];
                        $isCurrent = $page['current'] ?? ($number === $currentPage);
                    @endphp
                    <li>
                        @if ($isCurrent)
                            <span
                                aria-current="page"
                                class="inline-flex h-[44px] min-w-[44px] items-center justify-center border border-ink bg-ink px-3 font-mono text-sm font-medium text-paper"
                            >
                                {{ $number }}
                            </span>
                        @else
                            <a
                                href="{{ $page['url'] }}"
                                class="inline-flex h-[44px] min-w-[44px] items-center justify-center border border-rule bg-paper px-3 font-mono text-sm text-ink transition-colors duration-150 hover:border-ink hover:text-accent"
                            >
                                {{ $number }}
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <span class="font-mono text-xs text-ink-muted">
                Page {{ $currentPage }} of {{ $lastPage }}
            </span>
        @endif

        <div>
            @if ($nextUrl)
                <a
                    href="{{ $nextUrl }}"
                    rel="next"
                    class="inline-flex min-h-[44px] items-center border border-rule bg-paper px-4 font-sans text-sm font-medium text-ink transition-colors duration-150 hover:border-ink hover:text-accent"
                >
                    Next &rarr;
                </a>
            @else
                <span class="inline-flex min-h-[44px] items-center border border-rule bg-paper-muted px-4 font-sans text-sm text-ink-muted">
                    Next &rarr;
                </span>
            @endif
        </div>
    </nav>
@endif
