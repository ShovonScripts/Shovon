@php
    $name = $profile['full_name'] ?? 'Johirul Islam Shovon';
    $headline = $profile['headline'] ?? 'Full-Stack Digital Professional';
    $subheadline = $profile['subheadline'] ?? 'One Identity. Multiple Capabilities. A Complete Professional Journey.';
    $location = $profile['location'] ?? 'Dhaka, Bangladesh';
@endphp

<x-public.layouts.app
    :title="$name.' — '.$headline"
    :description="$profile['short_bio'] ?? ($name.' — '.$headline.' in '.$location.'.')"
>
    {{-- Hero --}}
    <section class="border-b border-rule bg-paper py-12 md:py-24">
        <div class="editorial-container">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:items-end">
                <div class="{{ ! empty($profile['portrait_url']) ? 'md:col-span-8' : 'md:col-span-9' }}">
                    <p class="font-sans text-xs font-semibold tracking-[0.14em] text-ink-muted uppercase">
                        {{ $location }}
                        @if (! empty($profile['availability']))
                            &middot; {{ $profile['availability'] }}
                        @endif
                    </p>
                    <h1 class="display-hero mt-3 font-display font-bold tracking-tight text-ink">
                        {{ $name }}
                    </h1>
                    <p class="mt-4 font-display text-2xl font-semibold text-accent md:text-3xl">
                        {{ $headline }}
                    </p>
                    <p class="editorial-measure mt-6 font-serif text-lg leading-relaxed text-ink-muted">
                        {{ $subheadline }}
                    </p>

                    @if (! empty($profile) || ! empty($experiences))
                        <div class="mt-8 flex flex-wrap gap-3">
                            @if (! empty($experiences))
                                <x-public.button variant="primary" :href="route('experience')">View Experience</x-public.button>
                            @endif
                            @if (! empty($profile))
                                <x-public.button variant="secondary" :href="route('about')">About &amp; Journey</x-public.button>
                            @endif
                        </div>
                    @endif
                </div>

                @if (! empty($profile['portrait_url']))
                    <div class="md:col-span-4 md:flex md:justify-end">
                        <img
                            src="{{ $profile['portrait_url'] }}"
                            alt="{{ $profile['portrait_alt'] ?? $name }}"
                            width="320"
                            height="320"
                            class="h-64 w-64 border border-rule object-cover md:h-72 md:w-72"
                        />
                    </div>
                @elseif (empty($experiences))
                    <div class="border-t border-rule pt-4 md:col-span-3 md:border-t-0 md:border-l md:pt-0 md:pl-6">
                        <p class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                            Platform Status
                        </p>
                        <p class="mt-2 font-serif text-base text-ink">
                            Foundation ready. Public records will appear here as they are published.
                        </p>
                    </div>
                @endif
            </div>

            @if (! empty($profile['social_links']))
                <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 border-t border-rule pt-4 font-sans text-sm" aria-label="Social links">
                    @foreach ($profile['social_links'] as $link)
                        <li>
                            <a
                                href="{{ $link['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[44px] items-center text-ink underline decoration-rule underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
                            >
                                {{ $link['platform'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- Latest Experience (hidden when empty) --}}
    @if (! empty($experiences))
        <section class="bg-paper-muted py-12 md:py-16">
            <div class="editorial-container">
                <x-public.section-header eyebrow="Career" title="Selected experience">
                    @if ($hasMoreExperience)
                        <x-slot:action>
                            <x-public.button variant="text" :href="route('experience')">
                                Full timeline &rarr;
                            </x-public.button>
                        </x-slot:action>
                    @endif
                </x-public.section-header>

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
            </div>
        </section>
    @endif

    {{-- Achievements (hidden when empty) --}}
    @if (! empty($achievements))
        <section class="bg-paper py-12 md:py-16">
            <div class="editorial-container">
                <x-public.section-header eyebrow="Recognition" title="Achievements" />

                <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($achievements as $ach)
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

    {{-- Honest empty state when nothing is published yet --}}
    @if (empty($profile) && empty($experiences) && empty($achievements))
        <section class="bg-paper-muted py-12 md:py-16">
            <div class="editorial-container">
                <x-public.section-header eyebrow="Overview" title="Publishing in progress" />

                <div class="mt-8">
                    <x-public.empty-state
                        title="No published records yet"
                        description="Profile details, verified experience, evidence-linked skills, case studies, and downloadable resumes will be published directly from Shovon Control Center."
                    />
                </div>
            </div>
        </section>
    @endif
</x-public.layouts.app>
