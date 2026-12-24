@props([
    'period',
    'title',
    'organization',
    'location' => null,
    'summary' => null,
    'items' => [],
    'isCurrent' => false,
])

<article {{ $attributes->merge(['class' => 'grid grid-cols-1 gap-4 border-t border-rule py-6 md:grid-cols-12 md:gap-8']) }}>
    <div class="md:col-span-3">
        <p class="font-mono text-sm font-medium text-ink">{{ $period }}</p>
        @if ($location)
            <p class="mt-1 font-sans text-xs text-ink-muted">{{ $location }}</p>
        @endif
        @if ($isCurrent)
            <span class="mt-2 inline-block border border-accent px-2 py-0.5 font-sans text-[11px] font-semibold tracking-wider text-accent uppercase">
                Current
            </span>
        @endif
    </div>

    <div class="md:col-span-9">
        <h3 class="font-display text-xl font-bold leading-snug text-ink">{{ $title }}</h3>
        <p class="mt-1 font-sans text-sm font-medium text-ink-muted">{{ $organization }}</p>

        @if ($summary)
            <p class="editorial-measure mt-3 font-serif text-base leading-relaxed text-ink">
                {{ $summary }}
            </p>
        @endif

        @if (! empty($items))
            <ul class="editorial-measure mt-4 space-y-2 border-l border-rule pl-4 font-serif text-base text-ink">
                @foreach ($items as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif

        {{ $slot }}
    </div>
</article>
