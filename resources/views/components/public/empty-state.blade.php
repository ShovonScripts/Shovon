@props([
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-3xl border border-rule bg-paper-muted p-7 md:p-10']) }} data-reveal>
    <div class="mb-4 inline-flex items-center gap-1.5" aria-hidden="true">
        <span class="h-2 w-2 rounded-full bg-google-blue"></span>
        <span class="h-2 w-2 rounded-full bg-google-red"></span>
        <span class="h-2 w-2 rounded-full bg-google-yellow"></span>
        <span class="h-2 w-2 rounded-full bg-google-green"></span>
    </div>

    <h3 class="font-display text-xl font-bold text-ink">{{ $title }}</h3>

    @if ($description)
        <p class="editorial-measure mt-2 font-sans text-base leading-relaxed text-ink-muted">
            {{ $description }}
        </p>
    @endif

    @if (trim($slot) !== '')
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
