@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex min-h-[44px] items-center justify-center gap-2 font-sans text-sm font-semibold tracking-wide transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent disabled:cursor-not-allowed disabled:opacity-50';

    $variants = [
        'primary' => 'border border-ink bg-ink px-5 py-2.5 text-paper hover:border-accent hover:bg-accent',
        'secondary' => 'border border-ink bg-paper px-5 py-2.5 text-ink hover:bg-paper-muted hover:text-accent hover:border-accent',
        'text' => 'border-b border-ink px-0 py-2 text-ink hover:border-accent hover:text-accent',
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
