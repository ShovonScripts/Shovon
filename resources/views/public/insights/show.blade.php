<x-public.layouts.app
    :title="$article['title'].' — Insights'"
    :description="$article['excerpt'] ?? $article['title']"
    :noindex="$article['noindex'] ?? false"
>
    <article class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <a
                href="{{ route('insights.index') }}"
                class="inline-flex min-h-[44px] items-center font-sans text-xs font-semibold tracking-[0.1em] text-ink-muted uppercase hover:text-accent"
            >
                &larr; All insights
            </a>

            <header class="mt-4 border-t-2 border-ink pt-5">
                <p class="font-mono text-xs text-ink-muted">
                    {{ $article['type_label'] }}
                    @if (! empty($article['category_name']))
                        &middot; {{ $article['category_name'] }}
                    @endif
                    @if (! empty($article['published_at']))
                        &middot; {{ $article['published_at'] }}
                    @endif
                </p>

                <h1 class="display-hero mt-2 font-display font-bold tracking-tight text-ink">
                    {{ $article['title'] }}
                </h1>

                @if (! empty($article['excerpt']))
                    <p class="editorial-measure mt-4 font-serif text-lg leading-relaxed text-ink-muted">
                        {{ $article['excerpt'] }}
                    </p>
                @endif
            </header>

            <div class="editorial-measure mt-10 space-y-4 border-t border-rule pt-8 font-serif text-lg leading-relaxed text-ink [&_a]:text-accent [&_a]:underline [&_code]:font-mono [&_code]:text-sm [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-2xl [&_h2]:font-bold [&_h3]:mt-6 [&_h3]:font-display [&_h3]:text-xl [&_h3]:font-bold [&_li]:my-1 [&_ol]:list-decimal [&_ol]:pl-6 [&_pre]:overflow-x-auto [&_pre]:border [&_pre]:border-rule [&_pre]:bg-paper-muted [&_pre]:p-4 [&_ul]:list-disc [&_ul]:pl-6">
                {!! $article['body_html'] !!}
            </div>
        </div>
    </article>
</x-public.layouts.app>
