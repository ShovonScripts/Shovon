<x-public.layouts.app
    :title="$title.' — Johirul Islam Shovon'"
    description="Current focus, projects, and learning priorities."
>
    <article class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    eyebrow="Now"
                    :title="$title"
                    :subtitle="$updatedAt ? 'Last updated '.$updatedAt : null"
                    as="h1"
                />
            </div>

            <div class="google-card markdown-prose editorial-measure mt-10 p-7 font-sans text-base md:p-10 md:text-lg" data-markdown-prose>
                {!! $bodyHtml !!}
            </div>
        </div>
    </article>
</x-public.layouts.app>
