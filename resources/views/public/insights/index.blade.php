<x-public.layouts.app
    title="Insights — Johirul Islam Shovon"
    description="Articles, research notes, and technical documentation."
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    eyebrow="Writing"
                    title="Insights &amp; notes"
                    subtitle="Articles, research notes, and system documentation written in Markdown."
                    as="h1"
                />
            </div>

            @if (! empty($categories) || ! empty($types))
                <div class="mt-8 space-y-3 border-b border-rule pb-5">
                    @if (! empty($categories))
                        <nav class="flex flex-nowrap gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible sm:pb-0" aria-label="Filter insights by category">
                            <a
                                href="{{ route('insights.index', array_filter(['type' => $activeType])) }}"
                                @if (! $activeCategory) aria-current="page" @endif
                                class="google-pill-interactive inline-flex min-h-[42px] shrink-0 items-center rounded-full border px-5 font-sans text-sm font-medium {{ ! $activeCategory ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                            >
                                All categories
                            </a>
                            @foreach ($categories as $category)
                                <a
                                    href="{{ route('insights.index', array_filter(['category' => $category['slug'], 'type' => $activeType])) }}"
                                    @if ($activeCategory === $category['slug']) aria-current="page" @endif
                                    class="google-pill-interactive inline-flex min-h-[42px] shrink-0 items-center rounded-full border px-5 font-sans text-sm font-medium {{ $activeCategory === $category['slug'] ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                                >
                                    {{ $category['name'] }}
                                </a>
                            @endforeach
                        </nav>
                    @endif

                    @if (! empty($types))
                        <nav class="flex flex-nowrap gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible sm:pb-0" aria-label="Filter insights by format">
                            <a
                                href="{{ route('insights.index', array_filter(['category' => $activeCategory])) }}"
                                @if (! $activeType) aria-current="page" @endif
                                class="google-pill-interactive inline-flex min-h-[38px] shrink-0 items-center rounded-full border px-4 font-sans text-xs font-semibold {{ ! $activeType ? 'border-accent bg-accent-soft text-accent-hover' : 'border-rule bg-paper-muted text-ink-muted hover:border-accent/40 hover:bg-surface-tonal hover:text-ink' }}"
                            >
                                All formats
                            </a>
                            @foreach ($types as $typeKey => $typeLabel)
                                <a
                                    href="{{ route('insights.index', array_filter(['category' => $activeCategory, 'type' => $typeKey])) }}"
                                    @if ($activeType === $typeKey) aria-current="page" @endif
                                    class="google-pill-interactive inline-flex min-h-[38px] shrink-0 items-center rounded-full border px-4 font-sans text-xs font-semibold {{ $activeType === $typeKey ? 'border-accent bg-accent-soft text-accent-hover' : 'border-rule bg-paper-muted text-ink-muted hover:border-accent/40 hover:bg-surface-tonal hover:text-ink' }}"
                                >
                                    {{ $typeLabel }}
                                </a>
                            @endforeach
                        </nav>
                    @endif
                </div>
            @endif

            @if (empty($articles))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No published articles yet"
                        description="Published articles, research notes, and documentation entries will appear here."
                    />
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
                    @foreach ($articles as $index => $article)
                        <article class="google-card group flex flex-col overflow-hidden p-6 md:p-7" data-reveal data-reveal-delay="{{ ($index % 2) * 70 }}">
                            @if (! empty($article['cover']))
                                <a href="{{ $article['url'] }}" class="-mx-6 -mt-6 mb-5 block aspect-[16/9] overflow-hidden border-b border-rule/80 bg-paper-muted md:-mx-7 md:-mt-7" tabindex="-1" aria-hidden="true">
                                    <picture class="block h-full w-full">
                                        @if (! empty($article['cover']['webp_url']))
                                            <source srcset="{{ $article['cover']['webp_url'] }}" type="image/webp" />
                                        @endif
                                        <img
                                            src="{{ $article['cover']['url'] }}"
                                            alt="{{ $article['cover']['alt'] ?? $article['title'] }}"
                                            width="{{ $article['cover']['width'] ?? 1200 }}"
                                            height="{{ $article['cover']['height'] ?? 675 }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.03]"
                                        />
                                    </picture>
                                </a>
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full bg-accent-soft px-3 py-1 font-sans text-xs font-semibold text-accent-hover">
                                    {{ $article['type_label'] }}
                                    @if (! empty($article['category_name']))
                                        &middot; {{ $article['category_name'] }}
                                    @endif
                                </span>
                                @if (! empty($article['published_at']) || ! empty($article['reading_minutes']))
                                    <span class="font-mono text-xs text-ink-muted">
                                        {{ implode(' · ', array_filter([$article['published_at'] ?? null, ! empty($article['reading_minutes']) ? $article['reading_minutes'].' min read' : null])) }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="display-card mt-4 font-display font-bold text-ink">
                                <a
                                    href="{{ $article['url'] }}"
                                    class="transition-colors duration-200 group-hover:text-accent-hover"
                                >
                                    {{ $article['title'] }}
                                </a>
                            </h2>

                            @if (! empty($article['excerpt']))
                                <p class="mt-3 flex-1 font-sans text-base leading-relaxed text-ink-muted">
                                    {{ $article['excerpt'] }}
                                </p>
                            @endif

                            <div class="mt-5 border-t border-rule pt-3">
                                <a
                                    href="{{ $article['url'] }}"
                                    class="inline-flex min-h-[44px] items-center gap-1.5 font-sans text-sm font-semibold text-accent-hover transition-colors hover:text-accent"
                                >
                                    <span>Read article</span>
                                    <span class="inline-block transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if (! empty($pagination))
                    <div class="mt-10">
                        <x-public.pagination
                            :current-page="$pagination['currentPage']"
                            :last-page="$pagination['lastPage']"
                            :prev-url="$pagination['prevUrl']"
                            :next-url="$pagination['nextUrl']"
                            :pages="$pagination['pages']"
                        />
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-public.layouts.app>
