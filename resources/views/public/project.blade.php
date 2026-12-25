<x-public.layouts.app
    :title="$project['title'].' — Projects — Johirul Islam Shovon'"
    :description="$project['outcome_line'] ?? $project['title']"
    :noindex="$project['noindex']"
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <nav aria-label="Breadcrumb" class="mb-6 font-sans text-xs text-ink-muted">
                <a href="{{ route('projects.index') }}" class="underline decoration-rule underline-offset-4 hover:text-accent hover:decoration-accent">
                    Projects
                </a>
                @if (! empty($project['category_name']))
                    <span class="mx-2">/</span>
                    <span>{{ $project['category_name'] }}</span>
                @endif
            </nav>

            <x-public.section-header
                as="h1"
                :eyebrow="$project['category_name'] ?: 'Case Study'"
                :title="$project['title']"
                :subtitle="$project['outcome_line']"
            />

            <dl class="mt-8 grid grid-cols-1 gap-6 border-y border-rule py-6 sm:grid-cols-2 lg:grid-cols-4">
                @if (! empty($project['role']))
                    <div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Role</dt>
                        <dd class="mt-1 font-sans text-sm text-ink">{{ $project['role'] }}</dd>
                    </div>
                @endif
                @if (! empty($project['period']))
                    <div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Period</dt>
                        <dd class="mt-1 font-mono text-sm text-ink">{{ $project['period'] }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Status</dt>
                    <dd class="mt-1 font-mono text-sm text-ink">{{ $project['state'] }}</dd>
                </div>
                @if (! empty($project['live_url']) || ! empty($project['repo_url']))
                    <div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Links</dt>
                        <dd class="mt-1 flex flex-wrap gap-4 font-sans text-sm">
                            @if (! empty($project['live_url']))
                                <a
                                    href="{{ $project['live_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-ink underline decoration-rule underline-offset-4 hover:text-accent hover:decoration-accent"
                                >
                                    Live site &rarr;
                                </a>
                            @endif
                            @if (! empty($project['repo_url']))
                                <a
                                    href="{{ $project['repo_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-ink underline decoration-rule underline-offset-4 hover:text-accent hover:decoration-accent"
                                >
                                    Repository &rarr;
                                </a>
                            @endif
                        </dd>
                    </div>
                @endif
            </dl>

            @if (! empty($project['tools']))
                <div class="mt-6 flex flex-wrap gap-2" aria-label="Stack">
                    @foreach ($project['tools'] as $tool)
                        <x-public.tag>{{ $tool }}</x-public.tag>
                    @endforeach
                </div>
            @endif

            @php
                $sections = array_filter([
                    'Problem' => $project['problem'],
                    'Constraints' => $project['constraints'],
                    'Approach' => $project['approach'],
                    'My contribution' => $project['contribution'],
                    'Result' => $project['result'],
                    'What I would change' => $project['retrospective'],
                ], fn ($val) => filled($val));
            @endphp

            @if (! empty($sections))
                <div class="mt-12 space-y-10">
                    @foreach ($sections as $heading => $body)
                        <section class="grid grid-cols-1 gap-4 border-t border-rule pt-6 md:grid-cols-12 md:gap-8">
                            <h2 class="font-display text-xl font-bold text-ink md:col-span-4">{{ $heading }}</h2>
                            <div class="editorial-measure space-y-3 font-serif text-base leading-relaxed text-ink md:col-span-8">
                                @foreach (preg_split('/\r\n|\r|\n/', trim($body)) as $paragraph)
                                    @if (trim($paragraph) !== '')
                                        <p>{{ trim($paragraph) }}</p>
                                    @endif
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
            @endif

            @if (! empty($project['gallery']))
                <section class="mt-12 border-t border-rule pt-8">
                    <h2 class="font-display text-2xl font-bold text-ink">Gallery</h2>
                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach ($project['gallery'] as $image)
                            <figure class="border border-rule bg-paper-muted p-2">
                                <img
                                    src="{{ $image['url'] }}"
                                    alt="{{ $image['alt'] }}"
                                    width="1200"
                                    height="750"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-auto w-full object-cover"
                                />
                                @if (! empty($image['alt']))
                                    <figcaption class="px-1 pt-2 font-sans text-xs text-ink-muted">{{ $image['alt'] }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </section>
            @endif

            @if (! empty($project['related_skills']))
                <section class="mt-12 border-t border-rule pt-8">
                    <h2 class="font-display text-xl font-bold text-ink">Related skills</h2>
                    <ul class="mt-4 flex flex-wrap gap-3">
                        @foreach ($project['related_skills'] as $related)
                            <li>
                                <a
                                    href="{{ $related['url'] }}"
                                    class="inline-flex min-h-[44px] items-center border border-rule bg-paper-muted px-4 font-sans text-sm font-medium text-ink transition-colors duration-150 hover:border-ink hover:text-accent"
                                >
                                    {{ $related['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </section>
</x-public.layouts.app>
