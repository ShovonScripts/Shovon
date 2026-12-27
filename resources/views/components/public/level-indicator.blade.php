@props([
    'level' => 1,
    'label',
    'definition' => null,
])

@php
    $normalized = max(0, min(4, (int) $level));
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-1.5']) }}>
    <div class="flex flex-wrap items-center gap-3">
        <span class="font-sans text-sm font-semibold text-ink">{{ $label }}</span>
        <span
            class="inline-flex items-center gap-1.5"
            role="img"
            aria-label="{{ $label }} ({{ $normalized }} of 4)"
        >
            @for ($i = 1; $i <= 4; $i++)
                <span
                    class="inline-block h-2 w-7 rounded-full transition-colors duration-200 {{ $i <= $normalized ? 'bg-accent' : 'border border-rule bg-surface-tonal' }}"
                    aria-hidden="true"
                ></span>
            @endfor
        </span>
    </div>

    @if ($definition)
        <p class="font-sans text-xs text-ink-muted">{{ $definition }}</p>
    @endif
</div>
