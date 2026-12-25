<x-public.layouts.app
    :title="$title.' — Johirul Islam Shovon'"
    description="Current focus, projects, and learning priorities."
>
    <article class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="Now"
                :title="$title"
                :subtitle="$updatedAt ? 'Last updated '.$updatedAt : null"
                as="h1"
            />

            <div class="editorial-measure mt-8 space-y-4 font-serif text-lg leading-relaxed text-ink [&_a]:text-accent [&_a]:underline [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-2xl [&_h2]:font-bold [&_li]:my-1 [&_ul]:list-disc [&_ul]:pl-6">
                {!! $bodyHtml !!}
            </div>
        </div>
    </article>
</x-public.layouts.app>
