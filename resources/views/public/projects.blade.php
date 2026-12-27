<x-public.layouts.app
    title="Projects — Johirul Islam Shovon"
    description="Published case studies with problem statements, approaches, roles, and verified outcomes."
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    as="h1"
                    eyebrow="Work"
                    title="Projects"
                    subtitle="Selected systems and products published with explicit owner permission."
                />
            </div>

            @if (! empty($categories))
                <nav aria-label="Filter by category" class="mt-8 flex flex-wrap gap-2 border-b border-rule pb-5">
                    <a
                        href="{{ route('projects.index') }}"
                        class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border px-5 font-sans text-sm font-medium {{ $selectedCategory === '' ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                    >
                        All projects
                    </a>
                    @foreach ($categories as $cat)
                        <a
                            href="{{ route('projects.index', ['category' => $cat['slug']]) }}"
                            class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border px-5 font-sans text-sm font-medium {{ $selectedCategory === $cat['slug'] ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                        >
                            {{ $cat['name'] }}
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
                            :href="$project['url']"
                            data-reveal-delay="{{ ($index % 2) * 80 }}"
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
