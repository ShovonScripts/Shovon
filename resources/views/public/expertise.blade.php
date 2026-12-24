<x-public.layouts.app
    title="Expertise — Johirul Islam Shovon"
    description="Skill categories, honest proficiency levels, tools, and linked public evidence."
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                as="h1"
                eyebrow="Capabilities"
                title="Expertise"
                subtitle="Organized by competency pillar, with software leading and each featured skill backed by public evidence."
            />

            @if (! empty($filterOptions))
                <nav aria-label="Filter by category" class="mt-8 flex flex-wrap gap-2 border-b border-rule pb-4">
                    <a
                        href="{{ route('expertise.index') }}"
                        class="inline-flex min-h-[44px] items-center border px-4 font-sans text-sm font-medium transition-colors duration-150 {{ $selectedCategory === '' ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
                    >
                        All categories
                    </a>
                    @foreach ($filterOptions as $opt)
                        <a
                            href="{{ route('expertise.index', ['category' => $opt['slug']]) }}"
                            class="inline-flex min-h-[44px] items-center border px-4 font-sans text-sm font-medium transition-colors duration-150 {{ $selectedCategory === $opt['slug'] ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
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
                <div class="mt-10 space-y-14">
                    @foreach ($categories as $category)
                        <section>
                            <div class="flex flex-wrap items-baseline justify-between gap-2 border-t-2 border-ink pt-4">
                                <div>
                                    @if ($category['is_lead'])
                                        <p class="font-sans text-xs font-semibold tracking-[0.12em] text-accent uppercase">Lead pillar</p>
                                    @endif
                                    <h2 class="display-section mt-1 font-display font-bold text-ink">{{ $category['name'] }}</h2>
                                    @if (! empty($category['description']))
                                        <p class="editorial-measure mt-2 font-serif text-base text-ink-muted">{{ $category['description'] }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 {{ $category['is_lead'] ? 'lg:grid-cols-3' : 'lg:grid-cols-3' }}">
                                @foreach ($category['skills'] as $skill)
                                    <article class="flex h-full flex-col border border-rule bg-paper p-5 transition-colors duration-150 hover:border-ink">
                                        <div class="flex items-start justify-between gap-2">
                                            <h3 class="font-display text-lg font-bold leading-snug text-ink">
                                                <a
                                                    href="{{ $skill['url'] }}"
                                                    class="underline decoration-transparent underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
                                                >
                                                    {{ $skill['name'] }}
                                                </a>
                                            </h3>
                                            @if ($skill['is_featured'])
                                                <span class="shrink-0 border border-accent px-1.5 py-0.5 font-mono text-[10px] font-semibold text-accent uppercase">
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
                                            <p class="mt-3 flex-1 font-serif text-sm leading-relaxed text-ink-muted">{{ $skill['description'] }}</p>
                                        @endif

                                        @if (! empty($skill['tools']))
                                            <ul class="mt-4 flex flex-wrap gap-1.5">
                                                @foreach ($skill['tools'] as $tool)
                                                    <li><x-public.tag>{{ $tool }}</x-public.tag></li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        <div class="mt-4 flex items-center justify-between border-t border-rule pt-3 font-sans text-xs">
                                            <span class="font-mono text-ink-muted">
                                                {{ $skill['public_evidence_count'] }} {{ $skill['public_evidence_count'] === 1 ? 'evidence item' : 'evidence items' }}
                                            </span>
                                            <a
                                                href="{{ $skill['url'] }}"
                                                class="inline-flex min-h-[44px] items-center font-medium text-ink underline decoration-rule underline-offset-4 hover:text-accent hover:decoration-accent"
                                            >
                                                Details &rarr;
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
