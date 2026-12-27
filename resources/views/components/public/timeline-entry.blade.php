@props([
    'period',
    'title',
    'organization',
    'location' => null,
    'summary' => null,
    'items' => [],
    'isCurrent' => false,
    'heading' => 'h3',
])

@php
    $headingTag = in_array($heading, ['h2', 'h3', 'h4'], true) ? $heading : 'h3';
@endphp

<article {{ $attributes->merge(['class' => 'google-card grid grid-cols-1 gap-4 p-6 md:grid-cols-12 md:gap-8 md:p-7']) }} data-reveal>
    <div class="md:col-span-3">
        <p class="font-mono text-sm font-medium text-ink">{{ $period }}</p>
        @if ($location)
            <p class="mt-1 font-sans text-xs text-ink-muted">{{ $location }}</p>
        @endif
        @if ($isCurrent)
            <span class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-google-green-soft px-3 py-1 font-sans text-xs font-semibold text-ink">
                <span class="h-2 w-2 rounded-full bg-google-green" aria-hidden="true"></span>
                Current
            </span>
        @endif
    </div>

    <div class="md:col-span-9">
        <{{ $headingTag }} class="font-display text-xl font-bold leading-snug text-ink">{{ $title }}</{{ $headingTag }}>
        <p class="mt-1 font-sans text-sm font-medium text-accent-hover">{{ $organization }}</p>

        @if ($summary)
            <p class="editorial-measure mt-3 font-sans text-base leading-relaxed text-ink-muted">
                {{ $summary }}
            </p>
        @endif

        @if (! empty($items))
            <ul class="editorial-measure mt-4 space-y-2 border-l-2 border-accent-soft pl-4 font-sans text-sm leading-relaxed text-ink md:text-base">
                @foreach ($items as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif

        {{ $slot }}
    </div>
</article>
