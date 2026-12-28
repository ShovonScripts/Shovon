@if (! empty($data['has_data']))
    <section class="border-b border-rule bg-paper-muted py-14 md:py-20">
        <div class="editorial-container">
            <div data-reveal>
                <x-public.section-header
                    :eyebrow="$data['eyebrow'] ?? 'Overview'"
                    :title="$data['title'] ?? 'Profile at a glance'"
                />
            </div>

            <dl class="mt-8 grid grid-cols-2 gap-4 md:gap-5 lg:grid-cols-4">
                @if (! empty($data['experience_duration']))
                    <div class="google-card flex flex-col p-5 md:p-6" data-reveal data-reveal-delay="0">
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-google-blue-soft text-accent">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="3" y="7" width="18" height="13" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                            </svg>
                        </div>
                        <dt class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                            Experience
                        </dt>
                        <dd class="mt-1.5 font-display text-2xl font-bold tracking-tight text-ink tabular-nums md:text-3xl">
                            {{ $data['experience_duration'] }}
                        </dd>
                        <p class="mt-auto pt-2 font-sans text-xs text-ink-muted">
                            {{ $data['roles_count'] }} {{ $data['roles_count'] === 1 ? 'published role' : 'published roles' }}
                        </p>
                    </div>
                @endif

                @if (($data['competency_categories_count'] ?? 0) > 0)
                    <div class="google-card flex flex-col p-5 md:p-6" data-reveal data-reveal-delay="65">
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-google-green-soft text-google-green">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 3 7.5 12 12l9-4.5L12 3Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 12 9 4.5 9-4.5M3 16.5 12 21l9-4.5" />
                            </svg>
                        </div>
                        <dt class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                            Competency pillars
                        </dt>
                        <dd class="mt-1.5 font-display text-2xl font-bold tracking-tight text-ink tabular-nums md:text-3xl">
                            {{ $data['competency_categories_count'] }}
                        </dd>
                        <p class="mt-auto pt-2 font-sans text-xs text-ink-muted">
                            {{ $data['published_skills_count'] }} {{ $data['published_skills_count'] === 1 ? 'published skill' : 'published skills' }}
                        </p>
                    </div>
                @endif

                @if (($data['published_projects_count'] ?? 0) > 0)
                    <div class="google-card flex flex-col p-5 md:p-6" data-reveal data-reveal-delay="130">
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-google-yellow-soft text-ink">
                            <svg class="h-5 w-5 text-google-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" />
                            </svg>
                        </div>
                        <dt class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                            Case studies
                        </dt>
                        <dd class="mt-1.5 font-display text-2xl font-bold tracking-tight text-ink tabular-nums md:text-3xl">
                            {{ $data['published_projects_count'] }}
                        </dd>
                        <p class="mt-auto pt-2 font-sans text-xs text-ink-muted">
                            Permission-cleared work
                        </p>
                    </div>
                @endif

                @if (! empty($data['industries']))
                    <div class="google-card flex flex-col p-5 md:p-6" data-reveal data-reveal-delay="195">
                        <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-google-red-soft text-google-red">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a13.5 13.5 0 0 1 0 18M12 3a13.5 13.5 0 0 0 0 18" />
                            </svg>
                        </div>
                        <dt class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                            Industries
                        </dt>
                        <dd class="mt-1.5 font-display text-2xl font-bold tracking-tight text-ink tabular-nums md:text-3xl">
                            {{ count($data['industries']) }}
                        </dd>
                        <p class="mt-auto pt-2 font-sans text-xs text-ink-muted">
                            {{ count($data['industries']) === 1 ? 'Sector served' : 'Sectors served' }}
                        </p>
                    </div>
                @endif
            </dl>

            @if (! empty($data['tools']) || ! empty($data['responsibilities']) || ! empty($data['industries']))
                <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-12 md:gap-6">
                    @if (! empty($data['tools']) || ! empty($data['industries']))
                        <div class="google-card flex flex-col p-6 {{ ! empty($data['responsibilities']) ? 'md:col-span-5' : 'md:col-span-12' }}" data-reveal>
                            @if (! empty($data['tools']))
                                <div class="flex items-center justify-between gap-3 border-b border-rule/80 pb-3.5">
                                    <h3 class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                                        Technology stack
                                    </h3>
                                    <span class="rounded-full bg-paper-muted px-2.5 py-0.5 font-mono text-[11px] text-ink-muted">
                                        {{ count($data['tools']) }} {{ \Illuminate\Support\Str::plural('tool', count($data['tools'])) }}
                                    </span>
                                </div>
                                <ul class="mt-4 flex flex-wrap gap-2" aria-label="Technology stack">
                                    @foreach ($data['tools'] as $tool)
                                        <li>
                                            <x-public.tag>{{ $tool }}</x-public.tag>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @if (! empty($data['industries']))
                                <div class="{{ ! empty($data['tools']) ? 'mt-auto pt-5' : '' }}">
                                    <div class="{{ ! empty($data['tools']) ? 'border-t border-rule/80 pt-4' : '' }}">
                                        <h3 class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                                            Industries
                                        </h3>
                                        <ul class="mt-3 flex flex-wrap gap-1.5" aria-label="Industries">
                                            @foreach ($data['industries'] as $industry)
                                                <li class="rounded-full bg-surface-tonal px-3 py-1 font-sans text-xs font-medium text-ink">
                                                    {{ $industry }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if (! empty($data['responsibilities']))
                        <div class="google-card p-6 {{ (! empty($data['tools']) || ! empty($data['industries'])) ? 'md:col-span-7' : 'md:col-span-12' }}" data-reveal data-reveal-delay="75">
                            <div class="flex items-center justify-between gap-3 border-b border-rule/80 pb-3.5">
                                <h3 class="font-mono text-[11px] font-semibold tracking-wider text-ink-muted uppercase">
                                    Key responsibilities
                                </h3>
                                <span class="rounded-full bg-accent-soft px-2.5 py-0.5 font-mono text-[11px] font-medium text-accent-hover">
                                    {{ count($data['responsibilities']) }} highlights
                                </span>
                            </div>
                            <ol class="mt-4 space-y-3.5 font-sans text-sm leading-relaxed text-ink md:text-[15px]">
                                @foreach ($data['responsibilities'] as $idx => $item)
                                    <li class="flex items-start gap-3.5">
                                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-paper-muted font-mono text-[11px] font-semibold text-accent-hover ring-1 ring-rule/80">
                                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endif
