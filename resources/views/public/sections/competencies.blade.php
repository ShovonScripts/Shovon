@if (! empty($data['categories']))
    <section class="border-b border-rule bg-paper-muted py-14 md:py-20">
        <div class="editorial-container">
            <div data-reveal>
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Capabilities'"
                    :title="$data['title'] ?? 'Competency pillars'"
                >
                    <x-slot:action>
                        <x-public.button variant="secondary" :href="route('expertise.index')">
                            Full expertise &rarr;
                        </x-public.button>
                    </x-slot:action>
                </x-public.section-header>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-12">
                @foreach ($data['categories'] as $index => $category)
                    <div
                        class="{{ $category['is_lead'] ? 'md:col-span-12 lg:col-span-8' : 'md:col-span-6 lg:col-span-4' }} google-card flex flex-col p-6 md:p-7"
                        data-reveal
                        data-reveal-delay="{{ ($index % 3) * 70 }}"
                    >
                        <div class="flex items-start justify-between gap-4 border-b border-rule pb-4">
                            <div>
                                @if ($category['is_lead'])
                                    <span class="mb-2 inline-flex items-center gap-1.5 rounded-full bg-accent-soft px-3 py-0.5 font-sans text-xs font-semibold text-accent-hover">
                                        <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                                        Primary pillar
                                    </span>
                                @endif
                                <h3 class="display-card font-display font-bold text-ink">
                                    <a
                                        href="{{ route('expertise.index', ['category' => $category['slug']]) }}"
                                        class="transition-colors duration-200 hover:text-accent-hover"
                                    >
                                        {{ $category['name'] }}
                                    </a>
                                </h3>
                            </div>
                        </div>

                        @if (! empty($category['description']))
                            <p class="mt-3 font-sans text-sm leading-relaxed text-ink-muted">
                                {{ $category['description'] }}
                            </p>
                        @endif

                        <ul class="mt-4 space-y-1">
                            @foreach ($category['skills'] as $skill)
                                <li>
                                    <a
                                        href="{{ $skill['url'] }}"
                                        class="group -mx-3 flex min-h-[44px] items-center justify-between gap-4 rounded-xl px-3 py-2 transition-colors duration-200 hover:bg-surface-tonal"
                                    >
                                        <span class="font-sans text-sm font-medium text-ink transition-colors group-hover:text-accent-hover">
                                            {{ $skill['name'] }}
                                        </span>
                                        @if (! empty($skill['level_label']))
                                            <span class="shrink-0 rounded-full bg-paper-muted px-2.5 py-0.5 font-mono text-xs text-ink-muted">
                                                {{ $skill['level_label'] }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
