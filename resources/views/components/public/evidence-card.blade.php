@props([
    'type',
    'title',
    'note' => null,
    'href' => null,
    'meta' => null,
    'heading' => 'h3',
])

@php
    $headingTag = in_array($heading, ['h2', 'h3', 'h4'], true) ? $heading : 'h3';
@endphp

<article {{ $attributes->merge(['class' => 'google-card group flex flex-col p-6']) }} data-reveal>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <span class="inline-flex items-center rounded-full bg-surface-tonal px-3 py-1 font-sans text-xs font-semibold text-ink-muted">
            {{ $type }}
        </span>
        @if ($meta)
            <span class="font-mono text-xs text-ink-muted">{{ $meta }}</span>
        @endif
    </div>

    <{{ $headingTag }} class="mt-3 font-display text-lg font-bold leading-snug text-ink">
        @if ($href)
            <a
                href="{{ $href }}"
                class="transition-colors duration-200 group-hover:text-accent-hover"
            >
                {{ $title }}
            </a>
        @else
            {{ $title }}
        @endif
    </{{ $headingTag }}>

    @if ($note)
        <p class="mt-2 font-sans text-sm leading-relaxed text-ink-muted">
            {{ $note }}
        </p>
    @endif
</article>
