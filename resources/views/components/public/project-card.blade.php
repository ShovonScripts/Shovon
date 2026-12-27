@props([
    'title',
    'outcome' => null,
    'period' => null,
    'category' => null,
    'href' => null,
    'tags' => [],
    'linkLabel' => 'Read case study',
    'heading' => 'h3',
])

@php
    $headingTag = in_array($heading, ['h2', 'h3', 'h4'], true) ? $heading : 'h3';
@endphp

<article {{ $attributes->merge(['class' => 'google-card group flex h-full flex-col p-6 md:p-7']) }} data-reveal>
    @if ($category || $period)
        <div class="flex flex-wrap items-center justify-between gap-2">
            @if ($category)
                <span class="inline-flex items-center rounded-full bg-accent-soft px-3 py-1 font-sans text-xs font-semibold text-accent-hover">
                    {{ $category }}
                </span>
            @endif
            @if ($period)
                <span class="font-mono text-xs text-ink-muted">{{ $period }}</span>
            @endif
        </div>
    @endif

    <{{ $headingTag }} class="display-card mt-4 font-display font-bold leading-snug text-ink">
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

    @if ($outcome)
        <p class="mt-3 flex-1 font-sans text-base leading-relaxed text-ink-muted">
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
        <div class="mt-6 border-t border-rule pt-4">
            <a
                href="{{ $href }}"
                class="inline-flex min-h-[44px] items-center gap-2 font-sans text-sm font-semibold text-accent-hover transition-colors duration-200 hover:text-accent"
            >
                <span>{{ $linkLabel }}</span>
                <span class="inline-block transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </a>
        </div>
    @endif
</article>
