<x-public.layouts.app
    title="Projects — Johirul Islam Shovon"
    description="Published case studies with problem statements, approaches, roles, and verified outcomes."
>
    @php
        $accentPalette = [
            'bg-google-blue',
            'bg-google-green',
            'bg-google-yellow',
            'bg-google-red',
        ];
        $projectCount = count($projects);
        $categoryCount = count($categories);
    @endphp

    <section class="google-hero-surface border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    as="h1"
                    eyebrow="Work"
                    title="Projects"
                    subtitle="Selected systems and products published with explicit owner permission."
                />

                @if ($projectCount > 0)
                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                            <span class="h-1.5 w-1.5 rounded-full bg-google-blue" aria-hidden="true"></span>
                            <strong class="font-semibold text-ink">{{ $projectCount }}</strong> {{ \Illuminate\Support\Str::plural('case study', $projectCount) }} shown
                        </span>
                        @if ($categoryCount > 0)
                            <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                                <span class="h-1.5 w-1.5 rounded-full bg-google-green" aria-hidden="true"></span>
                                <strong class="font-semibold text-ink">{{ $categoryCount }}</strong> {{ \Illuminate\Support\Str::plural('category', $categoryCount) }}
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            @if (! empty($categories))
                <nav aria-label="Filter by category" class="mt-8 flex flex-nowrap gap-2 overflow-x-auto border-b border-rule pb-5 sm:flex-wrap sm:overflow-visible">
                    <a
                        href="{{ route('projects.index') }}"
                        @if ($selectedCategory === '') aria-current="page" @endif
                        class="google-pill-interactive inline-flex min-h-[42px] shrink-0 items-center rounded-full border px-5 font-sans text-sm font-medium {{ $selectedCategory === '' ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                    >
                        All projects
                    </a>
                    @foreach ($categories as $catIndex => $cat)
                        @php
                            $isActive = $selectedCategory === $cat['slug'];
                            $dotColor = $accentPalette[$catIndex % count($accentPalette)];
                        @endphp
                        <a
                            href="{{ route('projects.index', ['category' => $cat['slug']]) }}"
                            @if ($isActive) aria-current="page" @endif
                            class="google-pill-interactive inline-flex min-h-[42px] shrink-0 items-center gap-2 rounded-full border px-5 font-sans text-sm font-medium {{ $isActive ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                        >
                            @if (! $isActive)
                                <span class="h-1.5 w-1.5 rounded-full {{ $dotColor }}" aria-hidden="true"></span>
                            @endif
                            <span>{{ $cat['name'] }}</span>
                        </a>
                    @endforeach
                </nav>
            @endif

            @if (empty($projects))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No published projects yet"
                        description="Case studies will appear here once approved and published from Shovon Control Center."
                    />
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($projects as $index => $project)
                        <x-public.project-card
                            heading="h2"
                            :category="$project['category_name']"
                            :period="$project['period']"
                            :title="$project['title']"
                            :outcome="$project['outcome_line']"
                            :tags="$project['tools']"
                            :thumbnail="$project['thumbnail'] ?? null"
                            :href="$project['url']"
                            data-reveal-delay="{{ ($index % 2) * 70 }}"
                        />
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
