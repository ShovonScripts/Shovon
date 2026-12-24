@props([
    'type',
    'title',
    'note' => null,
    'href' => null,
    'meta' => null,
])

<article {{ $attributes->merge(['class' => 'flex flex-col border border-rule bg-paper p-5 transition-colors duration-150 hover:border-ink']) }}>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <span class="font-sans text-xs font-semibold tracking-[0.1em] text-ink-muted uppercase">
            {{ $type }}
        </span>
        @if ($meta)
            <span class="font-mono text-xs text-ink-muted">{{ $meta }}</span>
        @endif
    </div>

    <h3 class="mt-2 font-display text-lg font-bold leading-snug text-ink">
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

    @if ($note)
        <p class="mt-2 font-serif text-sm leading-relaxed text-ink-muted">
            {{ $note }}
        </p>
    @endif
</article>
