@if (! empty($data['achievements']))
    <section class="border-b border-rule bg-paper-muted py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                :eyebrow="$data['eyebrow'] ?? 'Recognition'"
                :title="$data['title'] ?? 'Achievements'"
            />

            <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($data['achievements'] as $ach)
                    <x-public.evidence-card
                        :type="$ach['awarded_by'] ?: 'Achievement'"
                        :meta="$ach['achieved_on']"
                        :title="$ach['title']"
                        :note="$ach['description']"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endif
