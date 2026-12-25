@if (! empty($data['has_data']))
    <section class="border-b border-rule bg-paper-muted py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                :eyebrow="$data['eyebrow'] ?? 'Overview'"
                :title="$data['title'] ?? 'Profile at a glance'"
            />

            <dl class="mt-8 grid grid-cols-1 gap-px border border-rule bg-rule sm:grid-cols-2 lg:grid-cols-4">
                @if (! empty($data['experience_duration']))
                    <div class="bg-paper p-6">
                        <dt class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                            Experience
                        </dt>
                        <dd class="mt-2 font-display text-3xl font-bold tracking-tight text-ink">
                            {{ $data['experience_duration'] }}
                        </dd>
                        <p class="mt-1 font-mono text-xs text-ink-muted">
                            {{ $data['roles_count'] }} {{ $data['roles_count'] === 1 ? 'published role' : 'published roles' }}
                        </p>
                    </div>
                @endif

                @if (($data['competency_categories_count'] ?? 0) > 0)
                    <div class="bg-paper p-6">
                        <dt class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                            Competency pillars
                        </dt>
                        <dd class="mt-2 font-display text-3xl font-bold tracking-tight text-ink">
                            {{ $data['competency_categories_count'] }}
                        </dd>
                        <p class="mt-1 font-mono text-xs text-ink-muted">
                            {{ $data['published_skills_count'] }} {{ $data['published_skills_count'] === 1 ? 'published skill' : 'published skills' }}
                        </p>
                    </div>
                @endif

                @if (($data['published_projects_count'] ?? 0) > 0)
                    <div class="bg-paper p-6">
                        <dt class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                            Case studies
                        </dt>
                        <dd class="mt-2 font-display text-3xl font-bold tracking-tight text-ink">
                            {{ $data['published_projects_count'] }}
                        </dd>
                        <p class="mt-1 font-mono text-xs text-ink-muted">
                            Permission-cleared work
                        </p>
                    </div>
                @endif

                @if (! empty($data['industries']))
                    <div class="bg-paper p-6">
                        <dt class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                            Industries
                        </dt>
                        <dd class="mt-2 font-serif text-base leading-snug text-ink">
                            {{ implode(', ', $data['industries']) }}
                        </dd>
                    </div>
                @endif
            </dl>

            @if (! empty($data['tools']) || ! empty($data['responsibilities']))
                <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-12">
                    @if (! empty($data['tools']))
                        <div class="{{ ! empty($data['responsibilities']) ? 'md:col-span-5' : 'md:col-span-12' }}">
                            <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                                Technology stack
                            </h3>
                            <ul class="mt-3 flex flex-wrap gap-2" aria-label="Technology stack">
                                @foreach ($data['tools'] as $tool)
                                    <li>
                                        <x-public.tag>{{ $tool }}</x-public.tag>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (! empty($data['responsibilities']))
                        <div class="{{ ! empty($data['tools']) ? 'md:col-span-7' : 'md:col-span-12' }}">
                            <h3 class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                                Key responsibilities
                            </h3>
                            <ul class="mt-3 space-y-2 border-t border-rule pt-3 font-serif text-base leading-relaxed text-ink">
                                @foreach ($data['responsibilities'] as $item)
                                    <li class="flex gap-3">
                                        <span class="mt-2.5 h-1.5 w-1.5 shrink-0 bg-accent" aria-hidden="true"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endif
