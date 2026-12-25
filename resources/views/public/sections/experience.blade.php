@if (! empty($data['experiences']))
    <section class="border-b border-rule bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                :eyebrow="$data['eyebrow'] ?? 'Career'"
                :title="$data['title'] ?? 'Selected experience'"
            >
                @if (! empty($data['has_more']))
                    <x-slot:action>
                        <x-public.button variant="text" :href="route('experience')">
                            Full timeline &rarr;
                        </x-public.button>
                    </x-slot:action>
                @endif
            </x-public.section-header>

            <div class="mt-6">
                @foreach ($data['experiences'] as $exp)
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
        </div>
    </section>
@endif
