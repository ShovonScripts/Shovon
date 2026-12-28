@php
    $skillSchemas = [
        \App\Support\PublicSeo::breadcrumbs([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Expertise', 'url' => route('expertise.index')],
            ['name' => $skill['name'], 'url' => $skill['url']],
        ]),
    ];
@endphp

<x-public.layouts.app
    :title="$skill['name'].' — Expertise — Johirul Islam Shovon'"
    :description="$skill['description'] ?? ('Evidence and tools for '.$skill['name'].'.')"
    :schemas="$skillSchemas"
    :previewBanner="$previewBanner ?? null"
    :noindex="$skill['noindex']"
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 font-sans text-xs font-medium text-ink-muted">
                <a href="{{ route('expertise.index') }}" class="inline-flex min-h-[44px] items-center rounded-full px-3 transition-colors hover:bg-surface-tonal hover:text-accent-hover">
                    Expertise
                </a>
                @if (! empty($skill['category_name']))
                    <span aria-hidden="true">/</span>
                    <span>{{ $skill['category_name'] }}</span>
                @endif
            </nav>

            <div class="google-hero-stagger">
                <x-public.section-header
                    as="h1"
                    :eyebrow="$skill['category_name'] ?: 'Skill'"
                    :title="$skill['name']"
                    :subtitle="$skill['description']"
                />
            </div>

            <div class="mt-10 grid grid-cols-1 gap-8 border-t border-rule pt-8 md:grid-cols-12">
                <div class="space-y-5 md:col-span-4">
                    @if ($skill['level'] && $skill['level_label'])
                        <div class="google-card p-6">
                            <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Proficiency level</p>
                            <div class="mt-3">
                                <x-public.level-indicator
                                    :level="$skill['level']"
                                    :label="$skill['level_label']"
                                    :definition="$skill['level_definition']"
                                />
                            </div>
                        </div>
                    @endif

                    @if (! empty($skill['duration']))
                        <div class="google-card p-6">
                            <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Experience duration</p>
                            <p class="mt-2 font-mono text-lg font-medium text-ink">{{ $skill['duration'] }}</p>
                        </div>
                    @endif

                    @if (! empty($skill['tools']))
                        <div class="google-card p-6">
                            <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Tools &amp; stack</p>
                            <ul class="mt-3 flex flex-wrap gap-2">
                                @foreach ($skill['tools'] as $tool)
                                    <li><x-public.tag>{{ $tool }}</x-public.tag></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="md:col-span-8">
                    <h2 class="font-display text-2xl font-bold text-ink">Evidence</h2>

                    @if (empty($skill['evidence_groups']))
                        <div class="mt-4">
                            <x-public.empty-state
                                title="No public evidence linked yet"
                                description="Public projects, roles, certifications, or achievements proving this skill will appear here once published."
                            />
                        </div>
                    @else
                        <div class="mt-6 space-y-8">
                            @foreach ($skill['evidence_groups'] as $group)
                                <div>
                                    <h3 class="border-b border-rule pb-2 font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                        {{ $group['label'] }}
                                    </h3>
                                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        @foreach ($group['items'] as $index => $item)
                                            <x-public.evidence-card
                                                heading="h4"
                                                :type="$item['type_label']"
                                                :title="$item['title']"
                                                :note="$item['note']"
                                                :href="$item['href']"
                                                data-reveal-delay="{{ ($index % 2) * 70 }}"
                                            />
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-rule pt-8" data-reveal>
                <x-public.button variant="secondary" :href="route('expertise.index')">
                    &larr; All expertise
                </x-public.button>
                <x-public.button variant="primary" :href="route('projects.index')">
                    Browse case studies &rarr;
                </x-public.button>
            </div>
        </div>
    </section>
</x-public.layouts.app>
