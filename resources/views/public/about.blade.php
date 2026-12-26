<x-public.layouts.app
    :title="'About — '.($profile['full_name'] ?? 'Johirul Islam Shovon')"
    :description="$profile['short_bio'] ?? 'About Johirul Islam Shovon.'"
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            @if ($profile)
                <x-public.section-header
                    as="h1"
                    eyebrow="About"
                    :title="$profile['full_name']"
                    :subtitle="$profile['headline']"
                />

                <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-12">
                    <div class="{{ ! empty($profile['portrait_url']) ? 'md:col-span-8' : 'md:col-span-9' }}">
                        @if (! empty($profile['long_bio']))
                            <div class="editorial-measure space-y-4 font-serif text-lg leading-relaxed text-ink">
                                @foreach (preg_split('/\r\n|\r|\n/', trim($profile['long_bio'])) as $paragraph)
                                    @if (trim($paragraph) !== '')
                                        <p>{{ trim($paragraph) }}</p>
                                    @endif
                                @endforeach
                            </div>
                        @elseif (! empty($profile['short_bio']))
                            <p class="editorial-measure font-serif text-lg leading-relaxed text-ink">
                                {{ $profile['short_bio'] }}
                            </p>
                        @endif
                    </div>

                    <aside class="space-y-4 border-t border-rule pt-4 md:col-span-4 md:border-t-0 md:border-l md:pt-0 md:pl-8">
                        @if (! empty($profile['portrait_url']))
                            <img
                                src="{{ $profile['portrait_url'] }}"
                                alt="{{ $profile['portrait_alt'] ?? $profile['full_name'] }}"
                                width="280"
                                height="280"
                                class="h-60 w-60 border border-rule object-cover"
                            />
                        @endif

                        @if (! empty($profile['location']))
                            <div>
                                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Location</p>
                                <p class="mt-1 font-sans text-sm text-ink">{{ $profile['location'] }}</p>
                            </div>
                        @endif

                        @if (! empty($profile['availability']))
                            <div>
                                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Availability</p>
                                <p class="mt-1 font-sans text-sm text-ink">{{ $profile['availability'] }}</p>
                            </div>
                        @endif

                        @if (! empty($profile['public_email']))
                            <div>
                                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Email</p>
                                <a
                                    href="mailto:{{ $profile['public_email'] }}"
                                    class="mt-1 inline-block font-mono text-sm text-ink underline decoration-rule underline-offset-4 hover:text-accent hover:decoration-accent"
                                >
                                    {{ $profile['public_email'] }}
                                </a>
                            </div>
                        @endif

                        @if (! empty($profile['phone']))
                            <div>
                                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Phone</p>
                                <p class="mt-1 font-mono text-sm text-ink">{{ $profile['phone'] }}</p>
                            </div>
                        @endif

                        @if (! empty($profile['social_links']))
                            <div class="border-t border-rule pt-4">
                                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Links</p>
                                <ul class="mt-2 space-y-1">
                                    @foreach ($profile['social_links'] as $link)
                                        <li>
                                            <a
                                                href="{{ $link['url'] }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex min-h-[44px] items-center font-sans text-sm text-ink underline decoration-rule underline-offset-4 hover:text-accent hover:decoration-accent"
                                            >
                                                {{ ucfirst($link['platform']) }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </aside>
                </div>
            @else
                <x-public.section-header as="h1" eyebrow="About" title="About" />
                <div class="mt-8">
                    <x-public.empty-state
                        title="Profile not published yet"
                        description="Bio and identity details will appear here once published from Shovon Control Center."
                    />
                </div>
            @endif
        </div>
    </section>

    @if (! empty($educations))
        <section class="bg-paper-muted py-12 md:py-16">
            <div class="editorial-container">
                <x-public.section-header eyebrow="Background" title="Education" />
                <div class="mt-6">
                    @foreach ($educations as $edu)
                        <x-public.timeline-entry
                            :period="$edu['period']"
                            :location="$edu['field']"
                            :title="$edu['qualification']"
                            :organization="$edu['institution']"
                            :summary="$edu['result'] ? 'Result: '.$edu['result'] : null"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (! empty($certifications))
        <section class="bg-paper py-12 md:py-16">
            <div class="editorial-container">
                <x-public.section-header eyebrow="Credentials" title="Certifications" />
                <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($certifications as $cert)
                        <article class="flex flex-col border border-rule bg-paper p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">{{ $cert['issuer'] }}</span>
                                @if (! empty($cert['issued_on']))
                                    <span class="font-mono text-xs text-ink-muted">{{ $cert['issued_on'] }}</span>
                                @endif
                            </div>
                            <h3 class="mt-2 font-display text-lg font-bold text-ink">{{ $cert['name'] }}</h3>
                            @if (! empty($cert['credential_url']))
                                <a
                                    href="{{ $cert['credential_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-3 inline-flex min-h-[44px] items-center font-sans text-sm text-ink underline decoration-rule underline-offset-4 hover:text-accent hover:decoration-accent"
                                >
                                    View credential &rarr;
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (! empty($achievements))
        <section class="bg-paper-muted py-12 md:py-16">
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
</x-public.layouts.app>
