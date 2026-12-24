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

<div {{ $attributes->merge(['class' => 'border-t-2 border-ink pt-4']) }}>
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div class="max-w-3xl">
            @if ($eyebrow)
                <p class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                    {{ $eyebrow }}
                </p>
            @endif

            <{{ $tag }} class="display-section mt-1 font-display font-bold tracking-tight text-ink">
                {{ $title }}
            </{{ $tag }}>

            @if ($subtitle)
                <p class="editorial-measure mt-3 font-serif text-base text-ink-muted">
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
