<x-public.layouts.app
    title="Insights — Johirul Islam Shovon"
    description="Articles, research notes, and technical documentation."
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="Writing"
                title="Insights &amp; notes"
                subtitle="Articles, research notes, and system documentation written in Markdown."
                as="h1"
            />

            @if (! empty($categories))
                <nav class="mt-6 flex flex-wrap gap-2 border-b border-rule pb-4" aria-label="Filter insights by category">
                    <a
                        href="{{ route('insights.index') }}"
                        class="inline-flex min-h-[44px] items-center border px-4 font-sans text-xs font-medium {{ ! $activeCategory ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
                    >
                        All
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('insights.index', ['category' => $category['slug']]) }}"
                            class="inline-flex min-h-[44px] items-center border px-4 font-sans text-xs font-medium {{ $activeCategory === $category['slug'] ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
                        >
                            {{ $category['name'] }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @if (empty($articles))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No published articles yet"
                        description="Published articles, research notes, and documentation entries will appear here."
                    />
                </div>
            @else
                <div class="mt-8 divide-y divide-rule border-t border-b border-rule">
                    @foreach ($articles as $article)
                        <article class="py-6">
                            <p class="font-mono text-xs text-ink-muted">
                                {{ $article['type_label'] }}
                                @if (! empty($article['category_name']))
                                    &middot; {{ $article['category_name'] }}
                                @endif
                                @if (! empty($article['published_at']))
                                    &middot; {{ $article['published_at'] }}
                                @endif
                            </p>
                            <h2 class="display-card mt-2 font-display font-bold tracking-tight text-ink">
                                <a
                                    href="{{ $article['url'] }}"
                                    class="underline decoration-transparent underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
                                >
                                    {{ $article['title'] }}
                                </a>
                            </h2>
                            @if (! empty($article['excerpt']))
                                <p class="editorial-measure mt-2 font-serif text-base leading-relaxed text-ink-muted">
                                    {{ $article['excerpt'] }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
