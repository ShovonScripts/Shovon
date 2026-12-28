@php
    $articleSchemas = [
        \App\Support\PublicSeo::breadcrumbs([
            ['name' => 'Home', 'url' => route('home')],
            ['name' => 'Insights', 'url' => route('insights.index')],
            ['name' => $article['title'], 'url' => $article['url']],
        ]),
        array_filter([
            '@type' => 'Article',
            'headline' => $article['title'],
            'description' => $article['excerpt'] ?? $article['title'],
            'url' => $article['url'],
            'mainEntityOfPage' => $article['url'],
            'articleSection' => $article['category_name'] ?? $article['type_label'],
            'datePublished' => $article['published_at_iso'] ?? null,
            'dateModified' => $article['updated_at_iso'] ?? null,
        ]),
    ];
@endphp

<x-public.layouts.app
    :title="$article['title'].' — Insights'"
    :description="$article['excerpt'] ?? $article['title']"
    ogType="article"
    :publishedTime="$article['published_at_iso'] ?? null"
    :modifiedTime="$article['updated_at_iso'] ?? null"
    :ogImage="$article['cover']['url'] ?? null"
    :ogImageAlt="$article['cover']['alt'] ?? $article['title']"
    :schemas="$articleSchemas"
    :previewBanner="$previewBanner ?? null"
    :noindex="$article['noindex'] ?? false"
>
    <article class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <a
                href="{{ route('insights.index') }}"
                class="google-pill-interactive inline-flex min-h-[44px] items-center gap-2 rounded-full border border-rule bg-paper px-4 font-sans text-xs font-semibold text-ink-muted hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
            >
                &larr; All insights
            </a>

            <header class="google-hero-stagger mt-6 border-b border-rule pb-8">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center rounded-full bg-accent-soft px-3.5 py-1 font-sans text-xs font-semibold text-accent-hover">
                        {{ $article['type_label'] }}
                        @if (! empty($article['category_name']))
                            &middot; {{ $article['category_name'] }}
                        @endif
                    </span>
                    @if (! empty($article['published_at']))
                        <span class="font-mono text-xs text-ink-muted">{{ $article['published_at'] }}</span>
                    @endif
                    @if (! empty($article['reading_minutes']))
                        <span class="font-mono text-xs text-ink-muted">&middot; {{ $article['reading_minutes'] }} min read</span>
                    @endif
                </div>

                <h1 class="display-hero mt-4 font-display font-bold text-ink">
                    {{ $article['title'] }}
                </h1>

                @if (! empty($article['excerpt']))
                    <p class="editorial-measure mt-4 font-sans text-lg leading-relaxed text-ink-muted">
                        {{ $article['excerpt'] }}
                    </p>
                @endif
            </header>

            @if (! empty($article['cover']))
                <figure class="editorial-measure mt-8 overflow-hidden rounded-3xl border border-rule bg-paper-muted">
                    <picture class="block w-full">
                        @if (! empty($article['cover']['webp_url']))
                            <source srcset="{{ $article['cover']['webp_url'] }}" type="image/webp" />
                        @endif
                        <img
                            src="{{ $article['cover']['url'] }}"
                            alt="{{ $article['cover']['alt'] ?? $article['title'] }}"
                            width="{{ $article['cover']['width'] ?? 1200 }}"
                            height="{{ $article['cover']['height'] ?? 675 }}"
                            decoding="async"
                            class="h-auto w-full object-cover"
                        />
                    </picture>
                </figure>
            @endif

            <div class="markdown-prose editorial-measure mt-10 font-sans text-base md:text-lg" data-markdown-prose>
                {!! $article['body_html'] !!}
            </div>
        </div>
    </article>
</x-public.layouts.app>
