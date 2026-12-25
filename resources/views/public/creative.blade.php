<x-public.layouts.app
    title="Creative Works — Johirul Islam Shovon"
    description="Selected graphic design, brand identity, video editing, and visual content work."
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="Creative &amp; Media"
                title="Creative works"
                subtitle="Selected visual design, video editing, and media projects cleared for public display."
                as="h1"
            />

            @if (! empty($categories))
                <nav class="mt-6 flex flex-wrap gap-2 border-b border-rule pb-4" aria-label="Filter creative works by category">
                    <a
                        href="{{ route('creative') }}"
                        class="inline-flex min-h-[44px] items-center border px-4 font-sans text-xs font-medium {{ ! $activeCategory ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
                    >
                        All
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('creative', ['category' => $category['slug']]) }}"
                            class="inline-flex min-h-[44px] items-center border px-4 font-sans text-xs font-medium {{ $activeCategory === $category['slug'] ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
                        >
                            {{ $category['name'] }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @if (empty($works))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No published creative works yet"
                        description="Permission-cleared design and video works will appear here once published."
                    />
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-2">
                    @foreach ($works as $work)
                        <article class="border border-rule bg-paper p-6">
                            <p class="font-mono text-xs text-ink-muted">
                                {{ $work['category_name'] }}
                                @if (! empty($work['client_name']))
                                    &middot; {{ $work['client_name'] }}
                                @endif
                            </p>
                            <h2 class="display-card mt-2 font-display font-bold tracking-tight text-ink">
                                {{ $work['title'] }}
                            </h2>

                            @if (! empty($work['description']))
                                <p class="mt-3 font-serif text-base leading-relaxed text-ink-muted">
                                    {{ $work['description'] }}
                                </p>
                            @endif

                            @if (! empty($work['embed_url']))
                                <div class="mt-5 aspect-video w-full border border-rule bg-paper-muted">
                                    <iframe
                                        src="{{ $work['embed_url'] }}"
                                        title="{{ $work['title'] }}"
                                        loading="lazy"
                                        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen
                                        class="h-full w-full"
                                    ></iframe>
                                </div>
                            @endif

                            @if (! empty($work['gallery']))
                                <div class="mt-5 space-y-3">
                                    @foreach ($work['gallery'] as $image)
                                        <img
                                            src="{{ $image['url'] }}"
                                            alt="{{ $image['alt'] }}"
                                            width="800"
                                            height="600"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-auto w-full border border-rule object-cover"
                                        />
                                    @endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
