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
    :schemas="$articleSchemas"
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

            <div class="editorial-measure mt-10 space-y-4 font-sans text-base leading-relaxed text-ink md:text-lg [&_a]:font-medium [&_a]:text-accent-hover [&_a]:underline [&_code]:rounded-md [&_code]:bg-surface-tonal [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-sm [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-2xl [&_h2]:font-bold [&_h3]:mt-6 [&_h3]:font-display [&_h3]:text-xl [&_h3]:font-bold [&_li]:my-1 [&_ol]:list-decimal [&_ol]:pl-6 [&_pre]:overflow-x-auto [&_pre]:rounded-2xl [&_pre]:border [&_pre]:border-rule [&_pre]:bg-paper-muted [&_pre]:p-4 [&_ul]:list-disc [&_ul]:pl-6">
                {!! $article['body_html'] !!}
            </div>
        </div>
    </article>
</x-public.layouts.app>
