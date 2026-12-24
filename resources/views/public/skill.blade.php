<x-public.layouts.app
    :title="$skill['name'].' — Expertise — Johirul Islam Shovon'"
    :description="$skill['description'] ?? ('Evidence and tools for '.$skill['name'].'.')"
    :noindex="$skill['noindex']"
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <nav aria-label="Breadcrumb" class="mb-6 font-sans text-xs text-ink-muted">
                <a href="{{ route('expertise.index') }}" class="underline decoration-rule underline-offset-4 hover:text-accent hover:decoration-accent">
                    Expertise
                </a>
                @if (! empty($skill['category_name']))
                    <span class="mx-2">/</span>
                    <span>{{ $skill['category_name'] }}</span>
                @endif
            </nav>

            <x-public.section-header
                as="h1"
                :eyebrow="$skill['category_name'] ?: 'Skill'"
                :title="$skill['name']"
                :subtitle="$skill['description']"
            />

            <div class="mt-8 grid grid-cols-1 gap-8 border-t border-rule pt-8 md:grid-cols-12">
                <div class="space-y-6 md:col-span-4">
                    @if ($skill['level'] && $skill['level_label'])
                        <div class="border border-rule bg-paper-muted p-5">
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
                        <div class="border border-rule bg-paper p-5">
                            <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Experience duration</p>
                            <p class="mt-2 font-mono text-lg font-medium text-ink">{{ $skill['duration'] }}</p>
                        </div>
                    @endif

                    @if (! empty($skill['tools']))
                        <div class="border border-rule bg-paper p-5">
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
                                    <h3 class="border-b border-rule pb-2 font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                                        {{ $group['label'] }}
                                    </h3>
                                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        @foreach ($group['items'] as $item)
                                            <x-public.evidence-card
                                                :type="$item['type_label']"
                                                :title="$item['title']"
                                                :note="$item['note']"
                                                :href="$item['href']"
                                            />
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.app>
