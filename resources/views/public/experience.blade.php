<x-public.layouts.app
    title="Experience — Johirul Islam Shovon"
    description="Work history, responsibilities, and verified outcomes."
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                as="h1"
                eyebrow="Career"
                title="Experience"
                subtitle="Roles, responsibilities, and verified outcomes in reverse chronological order."
            />

            @if (empty($experiences))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No published experience yet"
                        description="Experience records will appear here once published from Shovon Control Center."
                    />
                </div>
            @else
                <div class="mt-6">
                    @foreach ($experiences as $exp)
                        <x-public.timeline-entry
                            :period="$exp['period']"
                            :location="$exp['location']"
                            :title="$exp['title']"
                            :organization="$exp['organization']"
                            :summary="$exp['summary']"
                            :items="$exp['bullets']"
                            :is-current="$exp['is_current']"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
