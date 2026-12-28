@if (! empty($data['projects']))
    <section class="border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div data-reveal>
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Work'"
                    :title="$data['title'] ?? 'Selected projects'"
                >
                    @if (! empty($data['has_more']))
                        <x-slot:action>
                            <x-public.button variant="secondary" :href="route('projects.index')">
                                All projects &rarr;
                            </x-public.button>
                        </x-slot:action>
                    @endif
                </x-public.section-header>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($data['projects'] as $index => $project)
                    <x-public.project-card
                        :title="$project['title']"
                        :outcome="$project['outcome_line']"
                        :period="$project['period']"
                        :category="$project['category_name']"
                        :href="$project['url']"
                        :tags="$project['tools']"
                        :thumbnail="$project['thumbnail'] ?? null"
                        data-reveal-delay="{{ ($index % 2) * 80 }}"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endif
