<x-public.layouts.app
    title="Expertise — Johirul Islam Shovon"
    description="Skill categories, honest proficiency levels, tools, and linked public evidence."
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    as="h1"
                    eyebrow="Capabilities"
                    title="Expertise"
                    subtitle="Organized by competency pillar, with software leading and each featured skill backed by public evidence."
                />
            </div>

            @if (! empty($filterOptions))
                <nav aria-label="Filter by category" class="mt-8 flex flex-wrap gap-2 border-b border-rule pb-5">
                    <a
                        href="{{ route('expertise.index') }}"
                        class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border px-5 font-sans text-sm font-medium {{ $selectedCategory === '' ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                    >
                        All categories
                    </a>
                    @foreach ($filterOptions as $opt)
                        <a
                            href="{{ route('expertise.index', ['category' => $opt['slug']]) }}"
                            class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border px-5 font-sans text-sm font-medium {{ $selectedCategory === $opt['slug'] ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                        >
                            {{ $opt['name'] }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @if (empty($categories))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No published skills yet"
                        description="Skills and linked evidence will appear here once published from Shovon Control Center."
                    />
                </div>
            @else
                <div class="mt-12 space-y-14">
                    @foreach ($categories as $category)
                        <section>
                            <div class="flex flex-wrap items-baseline justify-between gap-2" data-reveal>
                                <div>
                                    @if ($category['is_lead'])
                                        <span class="mb-2 inline-flex items-center gap-1.5 rounded-full bg-accent-soft px-3.5 py-1 font-sans text-xs font-semibold text-accent-hover">
                                            <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                                            Lead pillar
                                        </span>
                                    @endif
                                    <h2 class="display-section mt-1 font-display font-bold text-ink">{{ $category['name'] }}</h2>
                                    @if (! empty($category['description']))
                                        <p class="editorial-measure mt-2 font-sans text-base text-ink-muted">{{ $category['description'] }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                                @foreach ($category['skills'] as $index => $skill)
                                    <article class="google-card group flex h-full flex-col p-6" data-reveal data-reveal-delay="{{ ($index % 3) * 60 }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <h3 class="font-display text-lg font-bold leading-snug text-ink">
                                                <a
                                                    href="{{ $skill['url'] }}"
                                                    class="transition-colors duration-200 group-hover:text-accent-hover"
                                                >
                                                    {{ $skill['name'] }}
                                                </a>
                                            </h3>
                                            @if ($skill['is_featured'])
                                                <span class="shrink-0 rounded-full bg-accent-soft px-2.5 py-0.5 font-sans text-[11px] font-semibold text-accent-hover">
                                                    Featured
                                                </span>
                                            @endif
                                        </div>

                                        @if ($skill['level'] && $skill['level_label'])
                                            <div class="mt-3">
                                                <x-public.level-indicator :level="$skill['level']" :label="$skill['level_label']" />
                                            </div>
                                        @endif

                                        @if (! empty($skill['duration']))
                                            <p class="mt-2 font-mono text-xs text-ink-muted">{{ $skill['duration'] }}</p>
                                        @endif

                                        @if (! empty($skill['description']))
                                            <p class="mt-3 flex-1 font-sans text-sm leading-relaxed text-ink-muted">{{ $skill['description'] }}</p>
                                        @endif

                                        @if (! empty($skill['tools']))
                                            <ul class="mt-4 flex flex-wrap gap-1.5">
                                                @foreach ($skill['tools'] as $tool)
                                                    <li><x-public.tag>{{ $tool }}</x-public.tag></li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        <div class="mt-5 flex items-center justify-between border-t border-rule pt-3 font-sans text-xs">
                                            <span class="font-mono text-ink-muted">
                                                {{ $skill['public_evidence_count'] }} {{ $skill['public_evidence_count'] === 1 ? 'evidence item' : 'evidence items' }}
                                            </span>
                                            <a
                                                href="{{ $skill['url'] }}"
                                                class="inline-flex min-h-[44px] items-center gap-1 font-semibold text-accent-hover transition-colors hover:text-accent"
                                            >
                                                <span>Details</span>
                                                <span class="inline-block transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
