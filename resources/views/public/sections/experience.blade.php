@if (! empty($data['experiences']))
    <section class="border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div data-reveal>
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Career'"
                    :title="$data['title'] ?? 'Selected experience'"
                >
                    @if (! empty($data['has_more']))
                        <x-slot:action>
                            <x-public.button variant="secondary" :href="route('experience')">
                                Full timeline &rarr;
                            </x-public.button>
                        </x-slot:action>
                    @endif
                </x-public.section-header>
            </div>

            <div class="mt-8 space-y-5">
                @foreach ($data['experiences'] as $index => $exp)
                    <x-public.timeline-entry
                        :period="$exp['period']"
                        :location="$exp['location']"
                        :title="$exp['title']"
                        :organization="$exp['organization']"
                        :summary="$exp['summary']"
                        :responsibilities="$exp['responsibilities']"
                        :outcomes="$exp['outcomes']"
                        :projects="$exp['projects']"
                        :is-current="$exp['is_current']"
                        data-reveal-delay="{{ $index * 70 }}"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endif
