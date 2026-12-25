@if (! empty($data['categories']))
    <section class="border-b border-rule bg-paper-muted py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                :eyebrow="$data['eyebrow'] ?? 'Capabilities'"
                :title="$data['title'] ?? 'Competency pillars'"
            >
                <x-slot:action>
                    <x-public.button variant="text" :href="route('expertise.index')">
                        Full expertise &rarr;
                    </x-public.button>
                </x-slot:action>
            </x-public.section-header>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-12">
                @foreach ($data['categories'] as $category)
                    <div class="{{ $category['is_lead'] ? 'md:col-span-12 lg:col-span-8' : 'md:col-span-6 lg:col-span-4' }} flex flex-col border border-rule bg-paper p-6">
                        <div class="flex items-start justify-between gap-4 border-b border-rule pb-3">
                            <div>
                                @if ($category['is_lead'])
                                    <p class="font-sans text-[11px] font-semibold tracking-[0.12em] text-accent uppercase">
                                        Primary pillar
                                    </p>
                                @endif
                                <h3 class="display-card font-display font-bold tracking-tight text-ink">
                                    <a
                                        href="{{ route('expertise.index', ['category' => $category['slug']]) }}"
                                        class="underline decoration-transparent underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
                                    >
                                        {{ $category['name'] }}
                                    </a>
                                </h3>
                            </div>
                        </div>

                        @if (! empty($category['description']))
                            <p class="mt-3 font-serif text-sm leading-relaxed text-ink-muted">
                                {{ $category['description'] }}
                            </p>
                        @endif

                        <ul class="mt-4 divide-y divide-rule">
                            @foreach ($category['skills'] as $skill)
                                <li class="flex items-center justify-between gap-4 py-2.5">
                                    <a
                                        href="{{ $skill['url'] }}"
                                        class="font-sans text-sm font-medium text-ink underline decoration-rule underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
                                    >
                                        {{ $skill['name'] }}
                                    </a>
                                    @if (! empty($skill['level_label']))
                                        <span class="shrink-0 font-mono text-xs text-ink-muted">
                                            {{ $skill['level_label'] }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
