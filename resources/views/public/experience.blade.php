<x-public.layouts.app
    title="Experience — Johirul Islam Shovon"
    description="Work history, responsibilities, and verified outcomes."
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    as="h1"
                    eyebrow="Career"
                    title="Experience"
                    subtitle="Roles, responsibilities, and verified outcomes in reverse chronological order."
                />
            </div>

            @if (empty($experiences))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No published experience yet"
                        description="Experience records will appear here once published from Shovon Control Center."
                    />
                </div>
            @else
                <div class="mt-10 space-y-5">
                    @foreach ($experiences as $index => $exp)
                        <x-public.timeline-entry
                            heading="h2"
                            :period="$exp['period']"
                            :location="$exp['location']"
                            :title="$exp['title']"
                            :organization="$exp['organization']"
                            :summary="$exp['summary']"
                            :responsibilities="$exp['responsibilities']"
                            :outcomes="$exp['outcomes']"
                            :projects="$exp['projects']"
                            :is-current="$exp['is_current']"
                            data-reveal-delay="{{ ($index % 3) * 60 }}"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
