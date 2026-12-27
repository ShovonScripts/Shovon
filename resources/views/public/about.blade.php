<x-public.layouts.app
    :title="'About — '.($profile['full_name'] ?? 'Johirul Islam Shovon')"
    :description="$profile['short_bio'] ?? 'About Johirul Islam Shovon.'"
>
    <section class="google-hero-surface border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            @if ($profile)
                <div class="google-hero-stagger">
                    <x-public.section-header
                        as="h1"
                        eyebrow="About"
                        :title="$profile['full_name']"
                        :subtitle="$profile['headline']"
                    />
                </div>

                <div class="mt-10 grid grid-cols-1 gap-8 md:grid-cols-12">
                    <div class="{{ ! empty($profile['portrait_url']) ? 'md:col-span-8' : 'md:col-span-8' }}">
                        @if (! empty($profile['long_bio']))
                            <div class="editorial-measure space-y-5 font-sans text-base leading-relaxed text-ink md:text-lg">
                                @foreach (preg_split('/\r\n|\r|\n/', trim($profile['long_bio'])) as $paragraph)
                                    @if (trim($paragraph) !== '')
                                        <p>{{ trim($paragraph) }}</p>
                                    @endif
                                @endforeach
                            </div>
                        @elseif (! empty($profile['short_bio']))
                            <p class="editorial-measure font-sans text-base leading-relaxed text-ink md:text-lg">
                                {{ $profile['short_bio'] }}
                            </p>
                        @endif
                    </div>

                    <aside class="google-card space-y-5 p-6 md:col-span-4 md:self-start">
                        @if (! empty($profile['portrait_url']))
                            <picture>
                                @if (! empty($profile['portrait_webp_url']))
                                    <source srcset="{{ $profile['portrait_webp_url'] }}" type="image/webp" />
                                @endif
                                <img
                                    src="{{ $profile['portrait_url'] }}"
                                    alt="{{ $profile['portrait_alt'] ?? $profile['full_name'] }}"
                                    width="280"
                                    height="280"
                                    class="aspect-square w-full max-w-[240px] rounded-2xl object-cover"
                                />
                            </picture>
                        @endif

                        @if (! empty($profile['location']))
                            <div>
                                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Location</p>
                                <p class="mt-1 font-sans text-sm font-medium text-ink">{{ $profile['location'] }}</p>
                            </div>
                        @endif

                        @if (! empty($profile['availability']))
                            <div>
                                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Availability</p>
                                <p class="mt-1 inline-flex items-center gap-1.5 rounded-full bg-google-green-soft px-3 py-1 font-sans text-xs font-semibold text-ink">
                                    <span class="h-2 w-2 rounded-full bg-google-green" aria-hidden="true"></span>
                                    {{ $profile['availability'] }}
                                </p>
                            </div>
                        @endif

                        @if (! empty($profile['public_email']))
                            <div>
                                <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Email</p>
                                <a
                                    href="mailto:{{ $profile['public_email'] }}"
                                    class="inline-flex min-h-[44px] items-center font-mono text-sm font-medium text-accent-hover transition-colors hover:text-accent hover:underline"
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
                                <ul class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($profile['social_links'] as $link)
                                        <li>
                                            <a
                                                href="{{ $link['url'] }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border border-rule bg-paper-muted px-4 font-sans text-sm font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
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
        <section class="border-b border-rule bg-paper-muted py-14 md:py-20">
            <div class="editorial-container">
                <div data-reveal>
                    <x-public.section-header eyebrow="Background" title="Education" />
                </div>
                <div class="mt-8 space-y-5">
                    @foreach ($educations as $index => $edu)
                        <x-public.timeline-entry
                            :period="$edu['period']"
                            :location="$edu['field']"
                            :title="$edu['qualification']"
                            :organization="$edu['institution']"
                            :summary="$edu['result'] ? 'Result: '.$edu['result'] : null"
                            :logo="$edu['logo']"
                            :campus="$edu['campus']"
                            data-reveal-delay="{{ $index * 70 }}"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (! empty($certifications))
        <section class="border-b border-rule bg-paper py-14 md:py-20">
            <div class="editorial-container">
                <div data-reveal>
                    <x-public.section-header eyebrow="Credentials" title="Certifications" />
                </div>
                <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
                    @foreach ($certifications as $index => $cert)
                        <article class="google-card flex flex-col p-6" data-reveal data-reveal-delay="{{ ($index % 2) * 70 }}">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full bg-surface-tonal px-3 py-1 font-sans text-xs font-semibold text-ink-muted">
                                    {{ $cert['issuer'] }}
                                </span>
                                @if (! empty($cert['issued_on']) || ! empty($cert['expires_on']))
                                    <span class="font-mono text-xs text-ink-muted">
                                        @if (! empty($cert['issued_on']))
                                            {{ $cert['issued_on'] }}
                                        @endif
                                        @if (! empty($cert['expires_on']))
                                            &middot; Expires {{ $cert['expires_on'] }}
                                        @endif
                                    </span>
                                @endif
                            </div>
                            <h3 class="mt-3 font-display text-lg font-bold text-ink">{{ $cert['name'] }}</h3>
                            @if (! empty($cert['credential_url']))
                                <a
                                    href="{{ $cert['credential_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-4 inline-flex min-h-[44px] items-center gap-1.5 font-sans text-sm font-semibold text-accent-hover transition-colors hover:text-accent"
                                >
                                    <span>View credential</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (! empty($achievements))
        <section class="bg-paper-muted py-14 md:py-20">
            <div class="editorial-container">
                <div data-reveal>
                    <x-public.section-header eyebrow="Recognition" title="Achievements" />
                </div>
                <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
                    @foreach ($achievements as $index => $ach)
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
</x-public.layouts.app>
