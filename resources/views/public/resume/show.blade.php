@php
    $header = $snapshot['header'] ?? [];
    $summary = $snapshot['summary'] ?? null;
    $skills = $snapshot['skills'] ?? [];
    $experience = $snapshot['experience'] ?? [];
    $projects = $snapshot['projects'] ?? [];
    $education = $snapshot['education'] ?? [];
    $certifications = $snapshot['certifications'] ?? [];
    $achievements = $snapshot['achievements'] ?? [];
@endphp

<x-public.layouts.app
    :title="$variant['name'].' Resume — '.($header['full_name'] ?? 'Johirul Islam Shovon')"
    :description="$summary ?? ($variant['name'].' resume.')"
    :noindex="$variant['noindex'] ?? false"
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="Resume"
                :title="$variant['name']"
                :subtitle="'Version '.$variant['version'].(! empty($variant['updated_at']) ? ' · Updated '.$variant['updated_at'] : '')"
                as="h1"
            >
                <x-slot:action>
                    <x-public.button variant="primary" :href="$variant['download_url']">Download PDF</x-public.button>
                </x-slot:action>
            </x-public.section-header>

            @if (count($variants) > 1)
                <nav class="mt-6 flex flex-wrap gap-2 border-b border-rule pb-4" aria-label="Resume variants">
                    @foreach ($variants as $option)
                        <a
                            href="{{ $option['url'] }}"
                            class="inline-flex min-h-[44px] items-center border px-4 font-sans text-xs font-medium transition-colors duration-150 {{ $option['active'] ? 'border-ink bg-ink text-paper' : 'border-rule bg-paper text-ink hover:border-ink' }}"
                        >
                            {{ $option['name'] }}
                        </a>
                    @endforeach
                </nav>
            @endif

            <div class="mt-8 border border-rule bg-paper p-6 md:p-10">
                <header class="border-b-2 border-ink pb-5">
                    @if (! empty($header['full_name']))
                        <h2 class="font-display text-3xl font-bold tracking-tight text-ink">
                            {{ $header['full_name'] }}
                        </h2>
                    @endif
                    @if (! empty($header['headline']))
                        <p class="mt-1 font-sans text-lg font-medium text-accent">
                            {{ $header['headline'] }}
                        </p>
                    @endif
                    @php
                        $contactParts = array_filter([$header['location'] ?? null, $header['email'] ?? null, $header['phone'] ?? null]);
                    @endphp
                    @if (! empty($contactParts))
                        <p class="mt-2 font-mono text-xs text-ink-muted">
                            {{ implode(' · ', $contactParts) }}
                        </p>
                    @endif
                </header>

                @if (! empty($summary))
                    <div class="mt-8">
                        <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">Summary</h3>
                        <p class="editorial-measure mt-2 font-serif text-base leading-relaxed text-ink">{{ $summary }}</p>
                    </div>
                @endif

                @if (! empty($skills))
                    <div class="mt-8 border-t border-rule pt-6">
                        <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">Skills</h3>
                        <dl class="mt-3 space-y-2 font-serif text-base text-ink">
                            @foreach ($skills as $group)
                                <div>
                                    <dt class="inline font-sans text-sm font-semibold">{{ $group['category'] }}:</dt>
                                    <dd class="inline"> {{ implode(', ', $group['items']) }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif

                @if (! empty($experience))
                    <div class="mt-8 border-t border-rule pt-6">
                        <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">Experience</h3>
                        <div class="mt-4 space-y-6">
                            @foreach ($experience as $item)
                                <div>
                                    <p class="font-display text-lg font-bold text-ink">{{ $item['title'] }} — {{ $item['organization'] }}</p>
                                    <p class="font-mono text-xs text-ink-muted">
                                        {{ implode(' · ', array_filter([$item['period'] ?? null, $item['location'] ?? null])) }}
                                    </p>
                                    @if (! empty($item['summary']))
                                        <p class="editorial-measure mt-2 font-serif text-base leading-relaxed text-ink">{{ $item['summary'] }}</p>
                                    @endif
                                    @if (! empty($item['bullets']))
                                        <ul class="mt-2 list-disc space-y-1 pl-5 font-serif text-base text-ink">
                                            @foreach ($item['bullets'] as $bullet)
                                                <li>{{ $bullet }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($projects))
                    <div class="mt-8 border-t border-rule pt-6">
                        <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">Projects</h3>
                        <div class="mt-4 space-y-5">
                            @foreach ($projects as $project)
                                <div>
                                    <p class="font-display text-lg font-bold text-ink">{{ $project['title'] }}</p>
                                    <p class="font-mono text-xs text-ink-muted">
                                        {{ implode(' · ', array_filter([$project['role'] ?? null, $project['period'] ?? null, ! empty($project['tools']) ? implode(', ', $project['tools']) : null])) }}
                                    </p>
                                    @if (! empty($project['description']))
                                        <p class="editorial-measure mt-1.5 font-serif text-base leading-relaxed text-ink">{{ $project['description'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($education))
                    <div class="mt-8 border-t border-rule pt-6">
                        <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">Education</h3>
                        <div class="mt-3 space-y-4">
                            @foreach ($education as $ed)
                                <div>
                                    <p class="font-display text-base font-bold text-ink">
                                        {{ $ed['qualification'] }}@if (! empty($ed['field'])) — {{ $ed['field'] }} @endif
                                    </p>
                                    <p class="font-mono text-xs text-ink-muted">
                                        {{ implode(' · ', array_filter([$ed['institution'] ?? null, $ed['period'] ?? null])) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($certifications))
                    <div class="mt-8 border-t border-rule pt-6">
                        <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">Certifications</h3>
                        <ul class="mt-3 list-disc space-y-1 pl-5 font-serif text-base text-ink">
                            @foreach ($certifications as $cert)
                                <li>
                                    <strong>{{ $cert['name'] }}</strong>
                                    @if (! empty($cert['issuer'])) , {{ $cert['issuer'] }} @endif
                                    @if (! empty($cert['issued_on'])) ({{ $cert['issued_on'] }}) @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (! empty($achievements))
                    <div class="mt-8 border-t border-rule pt-6">
                        <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">Achievements</h3>
                        <div class="mt-3 space-y-3">
                            @foreach ($achievements as $ach)
                                <div>
                                    <p class="font-display text-base font-bold text-ink">{{ $ach['title'] }}</p>
                                    @if (! empty($ach['description']))
                                        <p class="font-serif text-base text-ink">{{ $ach['description'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-public.layouts.app>
