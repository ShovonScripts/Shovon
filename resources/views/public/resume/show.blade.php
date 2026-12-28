@php
    $header = $snapshot['header'] ?? [];
    $summary = $snapshot['summary'] ?? null;
    $skills = $snapshot['skills'] ?? [];
    $experience = $snapshot['experience'] ?? [];
    $projects = $snapshot['projects'] ?? [];
    $education = $snapshot['education'] ?? [];
    $certifications = $snapshot['certifications'] ?? [];
    $achievements = $snapshot['achievements'] ?? [];

    $formatLink = static function (string $url): string {
        $clean = preg_replace('#^https?://(www\.)?#i', '', trim($url));

        return rtrim((string) $clean, '/');
    };
@endphp

<x-public.layouts.app
    :title="$variant['name'].' Resume — '.($header['full_name'] ?? 'Johirul Islam Shovon')"
    :description="$summary ?? ($variant['name'].' resume.')"
    :noindex="$variant['noindex'] ?? false"
>
    <section class="resume-print-section google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container resume-print-container">
            <div class="print-hidden google-hero-stagger">
                <x-public.section-header
                    eyebrow="Resume"
                    :title="$variant['name']"
                    :subtitle="'Version '.$variant['version'].(! empty($variant['updated_at']) ? ' · Updated '.$variant['updated_at'] : '')"
                    as="h1"
                >
                    <x-slot:action>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <x-public.button variant="primary" :href="$variant['download_url']">Download PDF</x-public.button>
                            <x-public.button variant="secondary" type="button" x-data @click="window.print()">Print</x-public.button>
                        </div>
                    </x-slot:action>
                </x-public.section-header>
            </div>

            @if (count($variants) > 1)
                <nav class="print-hidden mt-8 flex flex-wrap gap-2 border-b border-rule pb-5" aria-label="Resume variants">
                    @foreach ($variants as $option)
                        <a
                            href="{{ $option['url'] }}"
                            class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border px-5 font-sans text-sm font-medium {{ $option['active'] ? 'border-accent bg-accent text-paper shadow-sm' : 'border-rule bg-paper text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover' }}"
                        >
                            {{ $option['name'] }}
                        </a>
                    @endforeach
                </nav>
            @endif

            <div class="resume-print-sheet google-card mt-8 p-6 md:p-10" data-reveal>
                <header class="resume-print-header border-b border-rule pb-6">
                    @if (! empty($header['full_name']))
                        <h2 class="resume-print-name font-display text-3xl font-bold tracking-tight text-ink">
                            {{ $header['full_name'] }}
                        </h2>
                    @endif
                    @if (! empty($header['headline']))
                        <p class="resume-print-headline mt-1 font-sans text-lg font-semibold text-accent-hover">
                            {{ $header['headline'] }}
                        </p>
                    @endif
                    @php
                        $contactParts = array_filter([$header['location'] ?? null, $header['email'] ?? null, $header['phone'] ?? null]);
                    @endphp
                    @if (! empty($contactParts))
                        <p class="resume-print-contact mt-2 font-mono text-xs text-ink-muted">
                            {{ implode(' · ', $contactParts) }}
                        </p>
                    @endif
                    @if (! empty($header['links']))
                        <ul class="print-hidden mt-3 flex flex-wrap gap-3 font-sans text-xs font-medium text-accent-hover">
                            @foreach ($header['links'] as $link)
                                <li>
                                    <a
                                        href="{{ $link['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-[44px] items-center hover:underline"
                                    >
                                        {{ ucfirst($link['platform']) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <p class="resume-print-links">
                            @foreach ($header['links'] as $idx => $link)
                                @if ($idx > 0) &nbsp;·&nbsp; @endif<span class="font-semibold text-ink-muted">{{ ucfirst($link['platform']) }}:</span> <a href="{{ $link['url'] }}">{{ $formatLink($link['url']) }}</a>
                            @endforeach
                        </p>
                    @endif
                </header>

                @if (! empty($summary))
                    <section class="resume-print-block mt-8">
                        <h3 class="resume-print-section-title font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Summary</h3>
                        <p class="resume-print-copy editorial-measure mt-2 font-sans text-base leading-relaxed text-ink">{{ $summary }}</p>
                    </section>
                @endif

                @if (! empty($skills))
                    <section class="resume-print-block mt-8 border-t border-rule pt-6">
                        <h3 class="resume-print-section-title font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Skills</h3>
                        <dl class="resume-print-skills mt-3 space-y-2 font-sans text-base text-ink">
                            @foreach ($skills as $group)
                                <div class="resume-print-skill-row">
                                    <dt class="inline font-semibold text-ink">{{ $group['category'] }}:</dt>
                                    <dd class="inline text-ink-muted"> {{ implode(', ', $group['items']) }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </section>
                @endif

                @if (! empty($experience))
                    <section class="resume-print-block mt-8 border-t border-rule pt-6">
                        <h3 class="resume-print-section-title font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Experience</h3>
                        <div class="resume-print-entries mt-4 space-y-6">
                            @foreach ($experience as $item)
                                <article class="resume-print-entry">
                                    <p class="resume-print-entry-title font-display text-lg font-bold text-ink">
                                        {{ $item['title'] }} <span class="font-semibold text-ink-muted">— {{ $item['organization'] }}</span>
                                    </p>
                                    @php
                                        $meta = implode(' · ', array_filter([$item['period'] ?? null, $item['location'] ?? null]));
                                    @endphp
                                    @if ($meta !== '')
                                        <p class="resume-print-entry-meta font-mono text-xs text-ink-muted">{{ $meta }}</p>
                                    @endif
                                    @if (! empty($item['summary']))
                                        <p class="resume-print-copy editorial-measure mt-2 font-sans text-base leading-relaxed text-ink-muted">{{ $item['summary'] }}</p>
                                    @endif
                                    @if (! empty($item['bullets']))
                                        <ul class="resume-print-list mt-2 list-disc space-y-1 pl-5 font-sans text-sm leading-relaxed text-ink md:text-base">
                                            @foreach ($item['bullets'] as $bullet)
                                                <li>{{ $bullet }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if (! empty($projects))
                    <section class="resume-print-block mt-8 border-t border-rule pt-6">
                        <h3 class="resume-print-section-title font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Projects</h3>
                        <div class="resume-print-entries mt-4 space-y-5">
                            @foreach ($projects as $project)
                                <article class="resume-print-entry">
                                    <p class="resume-print-entry-title font-display text-lg font-bold text-ink">{{ $project['title'] }}</p>
                                    @php
                                        $meta = implode(' · ', array_filter([$project['role'] ?? null, $project['period'] ?? null, ! empty($project['tools']) ? implode(', ', $project['tools']) : null]));
                                    @endphp
                                    @if ($meta !== '')
                                        <p class="resume-print-entry-meta font-mono text-xs text-ink-muted">{{ $meta }}</p>
                                    @endif
                                    @if (! empty($project['description']))
                                        <p class="resume-print-copy editorial-measure mt-1.5 font-sans text-base leading-relaxed text-ink-muted">{{ $project['description'] }}</p>
                                    @endif
                                    @if (! empty($project['url']))
                                        <p class="resume-print-entry-url mt-1 font-mono text-xs text-accent-hover">{{ $formatLink($project['url']) }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if (! empty($education))
                    <section class="resume-print-block mt-8 border-t border-rule pt-6">
                        <h3 class="resume-print-section-title font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Education</h3>
                        <div class="resume-print-entries mt-3 space-y-4">
                            @foreach ($education as $ed)
                                <article class="resume-print-entry">
                                    <p class="resume-print-entry-title font-display text-base font-bold text-ink">
                                        {{ $ed['qualification'] }}@if (! empty($ed['field'])) <span class="font-semibold text-ink-muted">— {{ $ed['field'] }}</span>@endif
                                    </p>
                                    <p class="resume-print-entry-meta font-mono text-xs text-ink-muted">
                                        {{ implode(' · ', array_filter([$ed['institution'] ?? null, $ed['period'] ?? null])) }}
                                    </p>
                                    @if (! empty($ed['result']))
                                        <p class="resume-print-copy mt-1 font-sans text-sm text-ink-muted">{{ $ed['result'] }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if (! empty($certifications))
                    <section class="resume-print-block mt-8 border-t border-rule pt-6">
                        <h3 class="resume-print-section-title font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Certifications</h3>
                        <ul class="resume-print-list mt-3 list-disc space-y-1 pl-5 font-sans text-base text-ink">
                            @foreach ($certifications as $cert)
                                <li>
                                    <strong>{{ $cert['name'] }}</strong>
                                    @if (! empty($cert['issuer'])), {{ $cert['issuer'] }}@endif
                                    @if (! empty($cert['issued_on'])) ({{ $cert['issued_on'] }})@endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if (! empty($achievements))
                    <section class="resume-print-block mt-8 border-t border-rule pt-6">
                        <h3 class="resume-print-section-title font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Achievements</h3>
                        <div class="resume-print-entries mt-3 space-y-3">
                            @foreach ($achievements as $ach)
                                <article class="resume-print-entry">
                                    <p class="resume-print-entry-title font-display text-base font-bold text-ink">{{ $ach['title'] }}</p>
                                    @if (! empty($ach['description']))
                                        <p class="resume-print-copy font-sans text-base text-ink-muted">{{ $ach['description'] }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </div>
    </section>
</x-public.layouts.app>
