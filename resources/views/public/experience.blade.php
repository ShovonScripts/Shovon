<x-public.layouts.app
    title="Experience — Johirul Islam Shovon"
    description="Work history, responsibilities, and verified outcomes."
>
    @php
        $rolesCount = count($experiences);
        $currentCount = collect($experiences)->where('is_current', true)->count();
        $projectsCount = collect($experiences)->flatMap(fn ($exp) => $exp['projects'] ?? [])->unique('url')->count();
    @endphp

    <section class="google-hero-surface border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    as="h1"
                    eyebrow="Career"
                    title="Experience"
                    subtitle="Roles, responsibilities, and verified outcomes in reverse chronological order."
                />

                @if ($rolesCount > 0)
                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                            <span class="h-1.5 w-1.5 rounded-full bg-google-blue" aria-hidden="true"></span>
                            <strong class="font-semibold text-ink">{{ $rolesCount }}</strong> {{ \Illuminate\Support\Str::plural('role', $rolesCount) }}
                        </span>
                        @if ($currentCount > 0)
                            <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                                <span class="h-1.5 w-1.5 rounded-full bg-google-green" aria-hidden="true"></span>
                                <strong class="font-semibold text-ink">{{ $currentCount }}</strong> current
                            </span>
                        @endif
                        @if ($projectsCount > 0)
                            <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                                <span class="h-1.5 w-1.5 rounded-full bg-google-yellow" aria-hidden="true"></span>
                                <strong class="font-semibold text-ink">{{ $projectsCount }}</strong> linked {{ \Illuminate\Support\Str::plural('case study', $projectsCount) }}
                            </span>
                        @endif
                    </div>
                @endif
            </div>

            @if (empty($experiences))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No published experience yet"
                        description="Experience records will appear here once published from Shovon Control Center."
                    />
                </div>
            @else
                <div class="relative mt-10">
                    {{-- Connected vertical timeline spine on desktop --}}
                    <div
                        class="pointer-events-none absolute top-4 bottom-4 left-[13.5rem] hidden w-px bg-gradient-to-b from-google-green/50 via-rule to-rule/40 md:block lg:left-[15.5rem]"
                        aria-hidden="true"
                    ></div>

                    <div class="space-y-6">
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
                                :logo="$exp['logo'] ?? null"
                                :is-current="$exp['is_current']"
                                :connected="true"
                                data-reveal-delay="{{ ($index % 3) * 60 }}"
                            />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
