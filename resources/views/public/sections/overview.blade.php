@if (! empty($data['has_data']))
    <section class="border-b border-rule bg-paper-muted py-14 md:py-20">
        <div class="editorial-container">
            <div data-reveal>
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Overview'"
                    :title="$data['title'] ?? 'Profile at a glance'"
                />
            </div>

            <dl class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @if (! empty($data['experience_duration']))
                    <div class="google-card p-6" data-reveal data-reveal-delay="0">
                        <div class="mb-3 inline-flex h-8 w-8 items-center justify-center rounded-full bg-google-blue-soft">
                            <span class="h-2.5 w-2.5 rounded-full bg-google-blue" aria-hidden="true"></span>
                        </div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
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
                    <div class="google-card p-6" data-reveal data-reveal-delay="70">
                        <div class="mb-3 inline-flex h-8 w-8 items-center justify-center rounded-full bg-google-green-soft">
                            <span class="h-2.5 w-2.5 rounded-full bg-google-green" aria-hidden="true"></span>
                        </div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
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
                    <div class="google-card p-6" data-reveal data-reveal-delay="140">
                        <div class="mb-3 inline-flex h-8 w-8 items-center justify-center rounded-full bg-google-yellow-soft">
                            <span class="h-2.5 w-2.5 rounded-full bg-google-yellow" aria-hidden="true"></span>
                        </div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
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
                    <div class="google-card p-6" data-reveal data-reveal-delay="210">
                        <div class="mb-3 inline-flex h-8 w-8 items-center justify-center rounded-full bg-google-red-soft">
                            <span class="h-2.5 w-2.5 rounded-full bg-google-red" aria-hidden="true"></span>
                        </div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                            Industries
                        </dt>
                        <dd class="mt-2 font-sans text-base font-medium leading-snug text-ink">
                            {{ implode(', ', $data['industries']) }}
                        </dd>
                    </div>
                @endif
            </dl>

            @if (! empty($data['tools']) || ! empty($data['responsibilities']))
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-12">
                    @if (! empty($data['tools']))
                        <div class="google-card p-6 {{ ! empty($data['responsibilities']) ? 'md:col-span-5' : 'md:col-span-12' }}" data-reveal>
                            <h3 class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                Technology stack
                            </h3>
                            <ul class="mt-4 flex flex-wrap gap-2" aria-label="Technology stack">
                                @foreach ($data['tools'] as $tool)
                                    <li>
                                        <x-public.tag>{{ $tool }}</x-public.tag>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (! empty($data['responsibilities']))
                        <div class="google-card p-6 {{ ! empty($data['tools']) ? 'md:col-span-7' : 'md:col-span-12' }}" data-reveal data-reveal-delay="80">
                            <h3 class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                                Key responsibilities
                            </h3>
                            <ul class="mt-4 space-y-2.5 font-sans text-sm leading-relaxed text-ink md:text-base">
                                @foreach ($data['responsibilities'] as $item)
                                    <li class="flex gap-3">
                                        <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-accent" aria-hidden="true"></span>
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
