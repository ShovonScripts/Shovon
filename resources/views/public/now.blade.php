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

            <div class="editorial-measure mt-8 space-y-4 font-serif text-lg leading-relaxed text-ink [&_a]:text-accent [&_a]:underline [&_code]:font-mono [&_code]:text-sm [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-2xl [&_h2]:font-bold [&_h3]:mt-6 [&_h3]:font-display [&_h3]:text-xl [&_h3]:font-bold [&_li]:my-1 [&_ol]:list-decimal [&_ol]:pl-6 [&_pre]:overflow-x-auto [&_pre]:border [&_pre]:border-rule [&_pre]:bg-paper-muted [&_pre]:p-4 [&_ul]:list-disc [&_ul]:pl-6">
                {!! $bodyHtml !!}
            </div>
        </div>
    </article>
</x-public.layouts.app>
