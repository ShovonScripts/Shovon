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

            <div class="relative mt-10">
                {{-- Connected vertical timeline spine on desktop --}}
                <div
                    class="pointer-events-none absolute top-4 bottom-4 left-[13.5rem] hidden w-px bg-gradient-to-b from-google-green/50 via-rule to-rule/40 md:block lg:left-[15.5rem]"
                    aria-hidden="true"
                ></div>

                <div class="space-y-6">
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
                            :logo="$exp['logo'] ?? null"
                            :is-current="$exp['is_current']"
                            :connected="true"
                            data-reveal-delay="{{ $index * 70 }}"
                        />
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
