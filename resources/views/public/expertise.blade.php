<x-public.layouts.app
    title="Expertise — Johirul Islam Shovon"
    description="Skill categories, honest proficiency levels, tools, and linked public evidence."
>
    @php
        $accentPalette = [
            ['dot' => 'bg-google-blue', 'soft' => 'bg-google-blue-soft', 'text' => 'text-accent-hover', 'hoverBorder' => 'hover:border-google-blue/45'],
            ['dot' => 'bg-google-green', 'soft' => 'bg-google-green-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-green/45'],
            ['dot' => 'bg-google-yellow', 'soft' => 'bg-google-yellow-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-yellow/55'],
            ['dot' => 'bg-google-red', 'soft' => 'bg-google-red-soft', 'text' => 'text-ink', 'hoverBorder' => 'hover:border-google-red/45'],
        ];

        $totalPillars = count($categories);
        $totalSkills = collect($categories)->sum(fn ($cat) => count($cat['skills'] ?? []));
        $totalEvidence = collect($categories)->flatMap(fn ($cat) => $cat['skills'] ?? [])->sum(fn ($s) => (int) ($s['public_evidence_count'] ?? 0));
    @endphp

    <section class="google-hero-surface border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    as="h1"
                    eyebrow="Capabilities"
                    title="Expertise"
                    subtitle="Organized by competency pillar, with software leading and each featured skill backed by public evidence."
                />

                @if ($totalSkills > 0)
                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                            <span class="h-1.5 w-1.5 rounded-full bg-google-blue" aria-hidden="true"></span>
                            <strong class="font-semibold text-ink">{{ $totalPillars }}</strong> {{ \Illuminate\Support\Str::plural('pillar', $totalPillars) }}
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                            <span class="h-1.5 w-1.5 rounded-full bg-google-green" aria-hidden="true"></span>
                            <strong class="font-semibold text-ink">{{ $totalSkills }}</strong> {{ \Illuminate\Support\Str::plural('skill', $totalSkills) }}
                        </span>
                        @if ($totalEvidence > 0)
                            <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                                <span class="h-1.5 w-1.5 rounded-full bg-google-yellow" aria-hidden="true"></span>
                                <strong class="font-semibold text-ink">{{ $totalEvidence }}</strong> linked {{ \Illuminate\Support\Str::plural('evidence item', $totalEvidence) }}
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            @if (! empty($filterOptions))
                <nav aria-label="Filter by category" class="mt-8 flex flex-nowrap gap-2 overflow-x-auto border-b border-rule pb-5 sm:flex-wrap sm:overflow-visible">
                    <a
                        href="{{ route('expertise.index') }}"
                        @if ($selectedCategory === '') aria-current="page" @endif
                        class="google-pill-interactive inline-flex min-h-[42px] shrink-0 items-center rounded-full border px-5 font-sans text-sm font-medium {{ $selectedCategory === '' ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                    >
                        All categories
                    </a>
                    @foreach ($filterOptions as $optIndex => $opt)
                        @php
                            $isActive = $selectedCategory === $opt['slug'];
                            $optAccent = $accentPalette[$optIndex % count($accentPalette)];
                        @endphp
                        <a
                            href="{{ route('expertise.index', ['category' => $opt['slug']]) }}"
                            @if ($isActive) aria-current="page" @endif
                            class="google-pill-interactive inline-flex min-h-[42px] shrink-0 items-center gap-2 rounded-full border px-5 font-sans text-sm font-medium {{ $isActive ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                        >
                            @if (! $isActive)
                                <span class="h-1.5 w-1.5 rounded-full {{ $optAccent['dot'] }}" aria-hidden="true"></span>
                            @endif
                            <span>{{ $opt['name'] }}</span>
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
                    @foreach ($categories as $catIndex => $category)
                        @php
                            $accent = $accentPalette[$catIndex % count($accentPalette)];
                            $skillCount = count($category['skills'] ?? []);
                            $gridClass = match ($skillCount) {
                                1 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-2',
                                2 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-2',
                                default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
                            };
                        @endphp

                        <section>
                            <div class="flex flex-col gap-3 border-b border-rule/80 pb-5 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                                <div>
                                    <div class="mb-2 flex items-center gap-2">
                                        @if ($category['is_lead'])
                                            <span class="inline-flex items-center gap-1.5 rounded-full {{ $accent['soft'] }} px-3 py-0.5 font-sans text-xs font-semibold {{ $accent['text'] }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $accent['dot'] }}" aria-hidden="true"></span>
                                                Primary pillar
                                            </span>
                                        @else
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full {{ $accent['soft'] }}" aria-hidden="true">
                                                <span class="h-2 w-2 rounded-full {{ $accent['dot'] }}"></span>
                                            </span>
                                            <span class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                                                Pillar
                                            </span>
                                        @endif
                                    </div>
                                    <h2 class="display-section font-display font-bold text-ink">{{ $category['name'] }}</h2>
                                    @if (! empty($category['description']))
                                        <p class="editorial-measure mt-2 font-sans text-sm leading-relaxed text-ink-muted md:text-base">{{ $category['description'] }}</p>
                                    @endif
                                </div>

                                <span class="shrink-0 self-start rounded-full border border-rule bg-paper-muted px-3 py-1 font-mono text-xs text-ink-muted sm:self-end">
                                    {{ $skillCount }} {{ \Illuminate\Support\Str::plural('skill', $skillCount) }}
                                </span>
                            </div>

                            <div class="mt-6 grid {{ $gridClass }} gap-5">
                                @foreach ($category['skills'] as $index => $skill)
                                    <article class="google-card group flex h-full flex-col p-6 {{ $accent['hoverBorder'] }}" data-reveal data-reveal-delay="{{ ($index % 3) * 55 }}">
                                        <div class="flex-1">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="flex min-w-0 items-center gap-2.5">
                                                    <span class="h-2 w-2 shrink-0 rounded-full {{ $accent['dot'] }} opacity-80 transition-opacity group-hover:opacity-100" aria-hidden="true"></span>
                                                    <h3 class="font-display text-lg font-bold leading-snug text-ink">
                                                        <a
                                                            href="{{ $skill['url'] }}"
                                                            class="transition-colors duration-200 group-hover:text-accent-hover"
                                                        >
                                                            {{ $skill['name'] }}
                                                        </a>
                                                    </h3>
                                                </div>
                                                @if ($skill['is_featured'])
                                                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-accent-soft px-2.5 py-0.5 font-sans text-[11px] font-semibold text-accent-hover">
                                                        Featured
                                                    </span>
                                                @endif
                                            </div>

                                            @if (($skill['level'] && $skill['level_label']) || ! empty($skill['duration']))
                                                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-2">
                                                    @if ($skill['level'] && $skill['level_label'])
                                                        <x-public.level-indicator :level="$skill['level']" :label="$skill['level_label']" />
                                                    @endif
                                                    @if (! empty($skill['duration']))
                                                        <span class="rounded-full bg-paper-muted px-2.5 py-0.5 font-mono text-[11px] text-ink-muted">
                                                            {{ $skill['duration'] }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif

                                            @if (! empty($skill['description']))
                                                <p class="mt-3.5 font-sans text-sm leading-relaxed text-ink-muted">{{ $skill['description'] }}</p>
                                            @endif

                                            @if (! empty($skill['tools']))
                                                <ul class="mt-4 flex flex-wrap gap-1.5">
                                                    @foreach ($skill['tools'] as $tool)
                                                        <li><x-public.tag>{{ $tool }}</x-public.tag></li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>

                                        <div class="mt-5 flex items-center justify-between border-t border-rule/80 pt-3 font-sans text-xs">
                                            <span class="font-mono text-ink-muted">
                                                {{ $skill['public_evidence_count'] }} {{ $skill['public_evidence_count'] === 1 ? 'evidence item' : 'evidence items' }}
                                            </span>
                                            <a
                                                href="{{ $skill['url'] }}"
                                                class="inline-flex min-h-[36px] items-center gap-1.5 font-semibold text-accent-hover transition-colors hover:text-accent"
                                            >
                                                <span>View details</span>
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
