@props([
    'eyebrow' => null,
    'title',
    'as' => 'h2',
    'subtitle' => null,
])

@php
    $allowedTags = ['h1', 'h2', 'h3', 'h4'];
    $tag = in_array($as, $allowedTags, true) ? $as : 'h2';
@endphp

<div {{ $attributes->merge(['class' => '']) }}>
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div class="max-w-3xl">
            @if ($eyebrow)
                <span class="inline-flex items-center gap-2 rounded-full bg-accent-soft px-3.5 py-1 font-sans text-xs font-semibold tracking-wide text-accent-hover">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </span>
            @endif

            <{{ $tag }} class="display-section mt-3 font-display font-bold text-ink">
                {{ $title }}
            </{{ $tag }}>

            @if ($subtitle)
                <p class="editorial-measure mt-3 font-sans text-base leading-relaxed text-ink-muted md:text-lg">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @if (isset($action))
            <div class="shrink-0">
                {{ $action }}
            </div>
        @endif
    </div>
</div>
