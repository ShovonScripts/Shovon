@if (! empty($data['projects']))
    <section class="border-b border-rule bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                :eyebrow="$data['eyebrow'] ?? 'Work'"
                :title="$data['title'] ?? 'Selected projects'"
            >
                @if (! empty($data['has_more']))
                    <x-slot:action>
                        <x-public.button variant="text" :href="route('projects.index')">
                            All projects &rarr;
                        </x-public.button>
                    </x-slot:action>
                @endif
            </x-public.section-header>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($data['projects'] as $project)
                    <x-public.project-card
                        :title="$project['title']"
                        :outcome="$project['outcome_line']"
                        :period="$project['period']"
                        :category="$project['category_name']"
                        :href="$project['url']"
                        :tags="$project['tools']"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endif
