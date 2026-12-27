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

            <div class="google-card editorial-measure mt-10 space-y-4 p-7 font-sans text-base leading-relaxed text-ink md:p-10 md:text-lg [&_a]:font-medium [&_a]:text-accent-hover [&_a]:underline [&_code]:rounded-md [&_code]:bg-surface-tonal [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-sm [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-2xl [&_h2]:font-bold [&_h3]:mt-6 [&_h3]:font-display [&_h3]:text-xl [&_h3]:font-bold [&_li]:my-1 [&_ol]:list-decimal [&_ol]:pl-6 [&_pre]:overflow-x-auto [&_pre]:rounded-2xl [&_pre]:border [&_pre]:border-rule [&_pre]:bg-paper-muted [&_pre]:p-4 [&_ul]:list-disc [&_ul]:pl-6">
                {!! $bodyHtml !!}
            </div>
        </div>
    </article>
</x-public.layouts.app>
