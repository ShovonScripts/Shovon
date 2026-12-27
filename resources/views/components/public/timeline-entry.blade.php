@props([
    'period',
    'title',
    'organization',
    'location' => null,
    'summary' => null,
    'items' => [],
    'responsibilities' => [],
    'outcomes' => [],
    'projects' => [],
    'isCurrent' => false,
    'heading' => 'h3',
])

@php
    $headingTag = in_array($heading, ['h2', 'h3', 'h4'], true) ? $heading : 'h3';
    $hasSplitLists = ! empty($responsibilities) || ! empty($outcomes);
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

        @if ($hasSplitLists)
            @if (! empty($responsibilities))
                <div class="mt-4">
                    <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Responsibilities</p>
                    <ul class="editorial-measure mt-2 space-y-2 border-l-2 border-accent-soft pl-4 font-sans text-sm leading-relaxed text-ink md:text-base">
                        @foreach ($responsibilities as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (! empty($outcomes))
                <div class="mt-4">
                    <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Verified outcomes</p>
                    <ul class="editorial-measure mt-2 space-y-2 border-l-2 border-google-green/50 pl-4 font-sans text-sm leading-relaxed text-ink md:text-base">
                        @foreach ($outcomes as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @elseif (! empty($items))
            <ul class="editorial-measure mt-4 space-y-2 border-l-2 border-accent-soft pl-4 font-sans text-sm leading-relaxed text-ink md:text-base">
                @foreach ($items as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif

        @if (! empty($projects))
            <div class="mt-5 border-t border-rule pt-4">
                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Linked case studies</p>
                <div class="mt-2.5 flex flex-wrap gap-2">
                    @foreach ($projects as $project)
                        <a
                            href="{{ $project['url'] }}"
                            class="google-pill-interactive inline-flex min-h-[44px] items-center gap-1.5 rounded-full border border-rule bg-paper-muted px-4 font-sans text-xs font-semibold text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                        >
                            <span>{{ $project['title'] }}</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{ $slot }}
    </div>
</article>
