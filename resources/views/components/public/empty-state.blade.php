@props([
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'border border-rule bg-paper-muted p-6 md:p-8']) }}>
    <h3 class="font-display text-xl font-bold text-ink">{{ $title }}</h3>

    @if ($description)
        <p class="editorial-measure mt-2 font-serif text-base leading-relaxed text-ink-muted">
            {{ $description }}
        </p>
    @endif

    @if (trim($slot) !== '')
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
