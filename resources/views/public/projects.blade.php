<x-public.layouts.app
    title="Projects — Johirul Islam Shovon"
    description="Published case studies with problem statements, approaches, roles, and verified outcomes."
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                as="h1"
                eyebrow="Work"
                title="Projects"
                subtitle="Selected systems and products published with explicit owner permission."
            />

            @if (! empty($categories))
                <nav aria-label="Filter by category" class="mt-8 flex flex-wrap gap-2 border-b border-rule pb-4">
                    <a
                        href="{{ route('projects.index') }}"
                        class="inline-flex min-h-[44px] items-center border px-4 font-sans text-sm font-medium transition-colors duration-150 {{ $selectedCategory === '' ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
                    >
                        All projects
                    </a>
                    @foreach ($categories as $cat)
                        <a
                            href="{{ route('projects.index', ['category' => $cat['slug']]) }}"
                            class="inline-flex min-h-[44px] items-center border px-4 font-sans text-sm font-medium transition-colors duration-150 {{ $selectedCategory === $cat['slug'] ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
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
                    @foreach ($projects as $project)
                        <x-public.project-card
                            :category="$project['category_name']"
                            :period="$project['period']"
                            :title="$project['title']"
                            :outcome="$project['outcome_line']"
                            :tags="$project['tools']"
                            :href="$project['url']"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
