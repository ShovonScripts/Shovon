@props([
    'title',
    'outcome' => null,
    'period' => null,
    'category' => null,
    'href' => null,
    'tags' => [],
    'thumbnail' => null,
    'linkLabel' => 'Read case study',
    'heading' => 'h3',
])

@php
    $headingTag = in_array($heading, ['h2', 'h3', 'h4'], true) ? $heading : 'h3';

    $palette = [
        ['dot' => 'bg-google-blue', 'soft' => 'bg-google-blue-soft', 'text' => 'text-accent-hover', 'hoverBorder' => 'hover:border-google-blue/45'],
        ['dot' => 'bg-google-green', 'soft' => 'bg-google-green-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-green/45'],
        ['dot' => 'bg-google-yellow', 'soft' => 'bg-google-yellow-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-yellow/55'],
        ['dot' => 'bg-google-red', 'soft' => 'bg-google-red-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-red/45'],
    ];
    $accent = $palette[abs(crc32((string) ($category ?? $title))) % count($palette)];
@endphp

<article {{ $attributes->merge(['class' => 'google-card group flex h-full flex-col overflow-hidden p-6 md:p-7 '.$accent['hoverBorder']]) }} data-reveal>
    @if (! empty($thumbnail))
        <div class="-mx-6 -mt-6 mb-5 aspect-[16/10] overflow-hidden border-b border-rule/80 bg-paper-muted md:-mx-7 md:-mt-7">
            @if ($href)
                <a href="{{ $href }}" class="block h-full w-full" tabindex="-1" aria-hidden="true">
            @endif
            <picture class="block h-full w-full">
                @if (! empty($thumbnail['webp_url']))
                    <source srcset="{{ $thumbnail['webp_url'] }}" type="image/webp" />
                @endif
                <img
                    src="{{ $thumbnail['url'] }}"
                    alt="{{ $thumbnail['alt'] ?? $title }}"
                    width="{{ $thumbnail['width'] ?? 800 }}"
                    height="{{ $thumbnail['height'] ?? 500 }}"
                    loading="lazy"
                    decoding="async"
                    class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.03]"
                />
            </picture>
            @if ($href)
                </a>
            @endif
        </div>
    @endif

    <div class="flex-1">
        @if ($category || $period)
            <div class="flex flex-wrap items-center justify-between gap-2">
                @if ($category)
                    <span class="inline-flex items-center gap-1.5 rounded-full {{ $accent['soft'] }} px-3 py-1 font-sans text-xs font-semibold {{ $accent['text'] }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $accent['dot'] }}" aria-hidden="true"></span>
                        {{ $category }}
                    </span>
                @endif
                @if ($period)
                    <span class="rounded-full bg-paper-muted px-2.5 py-0.5 font-mono text-[11px] font-medium text-ink-muted">
                        {{ $period }}
                    </span>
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
            <p class="mt-3 font-sans text-sm leading-relaxed text-ink-muted md:text-[15px]">
                {{ $outcome }}
            </p>
        @endif

        @if (! empty($tags))
            <ul class="mt-5 flex flex-wrap gap-1.5" aria-label="Technologies">
                @foreach ($tags as $tag)
                    <li>
                        <x-public.tag>{{ $tag }}</x-public.tag>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    @if ($href)
        <div class="mt-5 flex items-center justify-between border-t border-rule/80 pt-3.5">
            <a
                href="{{ $href }}"
                class="inline-flex min-h-[36px] items-center gap-1.5 font-sans text-sm font-semibold text-accent-hover transition-colors duration-200 hover:text-accent"
            >
                <span>{{ $linkLabel }}</span>
                <span class="inline-block transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </a>
        </div>
    @endif
</article>
