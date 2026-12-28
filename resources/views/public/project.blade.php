@php
    $firstImage = $project['gallery'][0] ?? null;
    $projectSchemas = [
        \App\Support\PublicSeo::breadcrumbs([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Projects', 'url' => route('projects.index')],
            ['name' => $project['title'], 'url' => $project['url']],
        ]),
        array_filter([
            '@type' => 'CreativeWork',
            'name' => $project['title'],
            'description' => $project['outcome_line'] ?? $project['problem'] ?? $project['title'],
            'url' => $project['url'],
            'datePublished' => $project['published_at_iso'] ?? null,
            'dateModified' => $project['updated_at_iso'] ?? null,
            'keywords' => ! empty($project['tools']) ? implode(', ', $project['tools']) : null,
            'image' => $firstImage['url'] ?? null,
        ]),
    ];
@endphp

<x-public.layouts.app
    :title="$project['title'].' — Projects — Johirul Islam Shovon'"
    :description="$project['outcome_line'] ?? $project['title']"
    :ogImage="$firstImage['url'] ?? null"
    :ogImageAlt="$firstImage['alt'] ?? $project['title']"
    :schemas="$projectSchemas"
    :previewBanner="$previewBanner ?? null"
    :noindex="$project['noindex']"
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 font-sans text-xs font-medium text-ink-muted">
                <a href="{{ route('projects.index') }}" class="inline-flex min-h-[44px] items-center rounded-full px-3 transition-colors hover:bg-surface-tonal hover:text-accent-hover">
                    Projects
                </a>
                @if (! empty($project['category_name']))
                    <span aria-hidden="true">/</span>
                    <span>{{ $project['category_name'] }}</span>
                @endif
            </nav>

            <div class="google-hero-stagger">
                <x-public.section-header
                    as="h1"
                    :eyebrow="$project['category_name'] ?: 'Case Study'"
                    :title="$project['title']"
                    :subtitle="$project['outcome_line']"
                />
            </div>

            <dl class="google-card mt-8 grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-4">
                @if (! empty($project['role']))
                    <div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Role</dt>
                        <dd class="mt-1 font-sans text-sm font-medium text-ink">{{ $project['role'] }}</dd>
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
                    <dd class="mt-1 inline-flex items-center rounded-full bg-surface-tonal px-3 py-0.5 font-mono text-xs font-medium text-ink">
                        {{ $project['state'] }}
                    </dd>
                </div>
                @if (! empty($project['live_url']) || ! empty($project['repo_url']))
                    <div>
                        <dt class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Links</dt>
                        <dd class="mt-1 flex flex-wrap gap-2 font-sans text-sm font-medium">
                            @if (! empty($project['live_url']))
                                <a
                                    href="{{ $project['live_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-[44px] items-center rounded-full px-2 -ml-2 text-accent-hover transition-colors hover:bg-surface-tonal hover:text-accent hover:underline"
                                >
                                    Live site &rarr;
                                </a>
                            @endif
                            @if (! empty($project['repo_url']))
                                <a
                                    href="{{ $project['repo_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-[44px] items-center rounded-full px-2 text-accent-hover transition-colors hover:bg-surface-tonal hover:text-accent hover:underline"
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
                <div class="mt-12 space-y-6">
                    @foreach ($sections as $heading => $body)
                        <section class="google-card grid grid-cols-1 gap-4 p-6 md:grid-cols-12 md:gap-8 md:p-8" data-reveal>
                            <h2 class="font-display text-xl font-bold text-ink md:col-span-4">{{ $heading }}</h2>
                            <div class="editorial-measure space-y-3 font-sans text-base leading-relaxed text-ink-muted md:col-span-8">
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
                <section class="mt-12 border-t border-rule pt-8" data-reveal>
                    <h2 class="font-display text-2xl font-bold text-ink">Gallery</h2>
                    <x-public.lightbox :items="$project['gallery']">
                        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
                            @foreach ($project['gallery'] as $index => $image)
                                <figure class="google-card overflow-hidden p-3">
                                    <button
                                        type="button"
                                        @click="show({{ $index }})"
                                        class="group block w-full cursor-zoom-in overflow-hidden rounded-2xl focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                                        aria-label="Inspect image: {{ $image['alt'] }}"
                                    >
                                        <picture>
                                            @if (! empty($image['webp_url']))
                                                <source srcset="{{ $image['webp_url'] }}" type="image/webp" />
                                            @endif
                                            <img
                                                src="{{ $image['url'] }}"
                                                alt="{{ $image['alt'] }}"
                                                width="{{ $image['width'] }}"
                                                height="{{ $image['height'] }}"
                                                loading="lazy"
                                                decoding="async"
                                                class="h-auto w-full rounded-2xl object-cover transition-transform duration-300 group-hover:scale-[1.015]"
                                            />
                                        </picture>
                                    </button>
                                    @if (! empty($image['alt']))
                                        <figcaption class="px-2 pt-3 font-sans text-xs text-ink-muted">{{ $image['alt'] }}</figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    </x-public.lightbox>
                </section>
            @endif

            @if (! empty($project['related_skills']))
                <section class="mt-12 border-t border-rule pt-8" data-reveal>
                    <h2 class="font-display text-xl font-bold text-ink">Related skills</h2>
                    <ul class="mt-4 flex flex-wrap gap-2.5">
                        @foreach ($project['related_skills'] as $related)
                            <li>
                                <a
                                    href="{{ $related['url'] }}"
                                    class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full border border-rule bg-paper px-5 font-sans text-sm font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                                >
                                    {{ $related['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-rule pt-8" data-reveal>
                <x-public.button variant="secondary" :href="route('projects.index')">
                    &larr; All projects
                </x-public.button>
                <x-public.button variant="primary" :href="route('contact.show')">
                    Start a conversation &rarr;
                </x-public.button>
            </div>
        </div>
    </section>
</x-public.layouts.app>
