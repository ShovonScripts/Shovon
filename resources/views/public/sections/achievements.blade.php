@if (! empty($data['achievements']))
    <section class="border-b border-rule bg-paper-muted py-14 md:py-20">
        <div class="editorial-container">
            <div data-reveal>
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Recognition'"
                    :title="$data['title'] ?? 'Achievements'"
                />
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
                @foreach ($data['achievements'] as $index => $ach)
                    <x-public.evidence-card
                        :type="$ach['awarded_by'] ?: 'Achievement'"
                        :meta="$ach['achieved_on']"
                        :title="$ach['title']"
                        :note="$ach['description']"
                        data-reveal-delay="{{ ($index % 2) * 70 }}"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endif
