@props([
    'period',
    'title',
    'organization',
    'location' => null,
    'summary' => null,
    'logo' => null,
    'campus' => null,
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
        <div class="flex items-start gap-4 md:block">
            @if (! empty($logo))
                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-rule bg-paper p-2 shadow-xs md:mb-3 md:h-20 md:w-20">
                    <picture class="flex h-full w-full items-center justify-center">
                        @if (! empty($logo['webp_url']))
                            <source srcset="{{ $logo['webp_url'] }}" type="image/webp" />
                        @endif
                        <img
                            src="{{ $logo['url'] }}"
                            alt="{{ $logo['alt'] }}"
                            width="{{ $logo['width'] }}"
                            height="{{ $logo['height'] }}"
                            loading="lazy"
                            decoding="async"
                            class="h-full w-full rounded-xl object-contain"
                        />
                    </picture>
                </div>
            @endif
            <div class="min-w-0">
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
        </div>
    </div>

    <div class="md:col-span-9 {{ ! empty($campus) ? 'grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start' : '' }}">
        <div class="{{ ! empty($campus) ? 'lg:col-span-7' : '' }}">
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

        @if (! empty($campus))
            <div class="lg:col-span-5">
                <x-public.lightbox :items="[$campus]">
                    <figure class="overflow-hidden rounded-2xl border border-rule bg-paper-muted">
                        <button
                            type="button"
                            @click="show(0)"
                            class="group relative block aspect-[16/10] w-full cursor-zoom-in overflow-hidden focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                            aria-label="Inspect image: {{ $campus['alt'] }}"
                        >
                            <picture>
                                @if (! empty($campus['webp_url']))
                                    <source srcset="{{ $campus['webp_url'] }}" type="image/webp" />
                                @endif
                                <img
                                    src="{{ $campus['url'] }}"
                                    alt="{{ $campus['alt'] }}"
                                    width="{{ $campus['width'] }}"
                                    height="{{ $campus['height'] }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                />
                            </picture>
                            <span class="pointer-events-none absolute right-2.5 bottom-2.5 inline-flex items-center gap-1 rounded-full border border-rule bg-paper/90 px-2.5 py-1 font-sans text-xs font-medium text-ink shadow-xs">
                                <svg class="h-3.5 w-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="M21 21l-4.35-4.35M11 8v6M8 11h6" />
                                </svg>
                                Zoom
                            </span>
                        </button>
                    </figure>
                </x-public.lightbox>
            </div>
        @endif
    </div>
</article>
