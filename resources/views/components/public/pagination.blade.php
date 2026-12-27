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
                    class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border border-rule bg-paper px-5 font-sans text-sm font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                >
                    &larr; Previous
                </a>
            @else
                <span class="inline-flex min-h-[44px] items-center rounded-full border border-rule bg-paper-muted px-5 font-sans text-sm text-ink-muted">
                    &larr; Previous
                </span>
            @endif
        </div>

        @if (! empty($pages))
            <ul class="flex flex-wrap items-center gap-1.5">
                @foreach ($pages as $page)
                    @php
                        $number = $page['number'];
                        $isCurrent = $page['current'] ?? ($number === $currentPage);
                    @endphp
                    <li>
                        @if ($isCurrent)
                            <span
                                aria-current="page"
                                class="inline-flex h-[44px] min-w-[44px] items-center justify-center rounded-full bg-accent px-3 font-mono text-sm font-semibold text-paper shadow-sm"
                            >
                                {{ $number }}
                            </span>
                        @else
                            <a
                                href="{{ $page['url'] }}"
                                class="google-pill-interactive inline-flex h-[44px] min-w-[44px] items-center justify-center rounded-full border border-rule bg-paper px-3 font-mono text-sm text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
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
                    class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border border-rule bg-paper px-5 font-sans text-sm font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                >
                    Next &rarr;
                </a>
            @else
                <span class="inline-flex min-h-[44px] items-center rounded-full border border-rule bg-paper-muted px-5 font-sans text-sm text-ink-muted">
                    Next &rarr;
                </span>
            @endif
        </div>
    </nav>
@endif
