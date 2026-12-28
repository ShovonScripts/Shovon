<x-public.layouts.app
    title="Creative Works — Johirul Islam Shovon"
    description="Selected graphic design, brand identity, video editing, and visual content work."
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    eyebrow="Creative &amp; Media"
                    title="Creative works"
                    subtitle="Selected visual design, video editing, and media projects cleared for public display."
                    as="h1"
                />
            </div>

            @if (! empty($categories))
                <nav class="mt-8 flex flex-nowrap gap-2 overflow-x-auto border-b border-rule pb-5 sm:flex-wrap sm:overflow-visible" aria-label="Filter creative works by category">
                    <a
                        href="{{ route('creative') }}"
                        @if (! $activeCategory) aria-current="page" @endif
                        class="google-pill-interactive inline-flex min-h-[42px] shrink-0 items-center rounded-full border px-5 font-sans text-sm font-medium {{ ! $activeCategory ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                    >
                        All
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('creative', ['category' => $category['slug']]) }}"
                            @if ($activeCategory === $category['slug']) aria-current="page" @endif
                            class="google-pill-interactive inline-flex min-h-[42px] shrink-0 items-center rounded-full border px-5 font-sans text-sm font-medium {{ $activeCategory === $category['slug'] ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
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
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($works as $index => $work)
                        <article class="google-card p-6 md:p-7" data-reveal data-reveal-delay="{{ ($index % 2) * 80 }}">
                            <p class="inline-flex items-center rounded-full bg-surface-tonal px-3 py-1 font-sans text-xs font-semibold text-ink-muted">
                                {{ $work['category_name'] }}
                                @if (! empty($work['client_name']))
                                    &middot; {{ $work['client_name'] }}
                                @endif
                            </p>
                            <h2 class="display-card mt-4 font-display font-bold text-ink">
                                {{ $work['title'] }}
                            </h2>

                            @if (! empty($work['description']))
                                <p class="mt-3 font-sans text-base leading-relaxed text-ink-muted">
                                    {{ $work['description'] }}
                                </p>
                            @endif

                            @if (! empty($work['embed_url']))
                                <div class="mt-5 aspect-video w-full overflow-hidden rounded-2xl border border-rule bg-paper-muted">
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
                                <x-public.lightbox :items="$work['gallery']">
                                    <div class="mt-5 grid gap-3 {{ count($work['gallery']) > 1 ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1' }}">
                                        @foreach ($work['gallery'] as $imgIndex => $image)
                                            <button
                                                type="button"
                                                @click="show({{ $imgIndex }})"
                                                class="group block w-full cursor-zoom-in overflow-hidden rounded-2xl border border-rule focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                                aria-label="Inspect image: {{ $image['alt'] }}"
                                            >
                                                <picture>
                                                    @if (! empty($image['webp_url']))
                                                        <source srcset="{{ $image['webp_url'] }}" type="image/webp" />
                                                    @endif
                                                    <img
                                                        src="{{ $image['url'] }}"
                                                        alt="{{ $image['alt'] }}"
                                                        width="{{ $image['width'] }}"
                                                        height="{{ $image['height'] }}"
                                                        loading="lazy"
                                                        decoding="async"
                                                        class="h-auto w-full object-cover transition-transform duration-300 group-hover:scale-[1.015]"
                                                    />
                                                </picture>
                                            </button>
                                        @endforeach
                                    </div>
                                </x-public.lightbox>
                            @endif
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
