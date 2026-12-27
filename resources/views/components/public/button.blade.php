@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'google-pill-interactive inline-flex min-h-[44px] items-center justify-center gap-2 rounded-full font-sans text-sm font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent disabled:cursor-not-allowed disabled:opacity-50';

    $variants = [
        'primary' => 'bg-accent px-6 py-2.5 text-paper shadow-sm hover:bg-accent-hover hover:shadow-md',
        'secondary' => 'border border-rule bg-paper px-6 py-2.5 text-accent-hover hover:border-accent/40 hover:bg-accent-soft',
        'tonal' => 'bg-accent-soft px-6 py-2.5 text-accent-hover hover:bg-surface-tonal',
        'text' => 'px-4 py-2 text-accent-hover hover:bg-accent-soft',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
