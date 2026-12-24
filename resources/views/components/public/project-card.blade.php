@props([
    'title',
    'outcome' => null,
    'period' => null,
    'category' => null,
    'href' => null,
    'tags' => [],
    'linkLabel' => 'Read case study',
])

<article {{ $attributes->merge(['class' => 'flex h-full flex-col border border-rule bg-paper p-6 transition-colors duration-150 hover:border-ink']) }}>
    @if ($category || $period)
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-rule pb-3 font-mono text-xs text-ink-muted">
            @if ($category)
                <span class="uppercase tracking-wider">{{ $category }}</span>
            @endif
            @if ($period)
                <span>{{ $period }}</span>
            @endif
        </div>
    @endif

    <h3 class="display-card mt-4 font-display font-bold leading-snug tracking-tight text-ink">
        @if ($href)
            <a
                href="{{ $href }}"
                class="underline decoration-transparent underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
            >
                {{ $title }}
            </a>
        @else
            {{ $title }}
        @endif
    </h3>

    @if ($outcome)
        <p class="mt-3 flex-1 font-serif text-base leading-relaxed text-ink-muted">
            {{ $outcome }}
        </p>
    @endif

    @if (! empty($tags))
        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Technologies">
            @foreach ($tags as $tag)
                <li>
                    <x-public.tag>{{ $tag }}</x-public.tag>
                </li>
            @endforeach
        </ul>
    @endif

    @if ($href)
        <div class="mt-5 border-t border-rule pt-3">
            <a
                href="{{ $href }}"
                class="inline-flex min-h-[44px] items-center gap-2 font-sans text-sm font-medium text-ink underline decoration-rule underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
            >
                <span>{{ $linkLabel }}</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    @endif
</article>
