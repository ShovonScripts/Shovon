<x-public.layouts.app
    title="Page not found — SHOVON"
    description="The requested page could not be found or is not publicly available."
    :noindex="true"
>
    <section class="google-hero-surface bg-paper py-16 md:py-24">
        <div class="editorial-container">
            <div class="google-card max-w-2xl p-8 md:p-12">
                <div class="mb-4 inline-flex items-center gap-1.5" aria-hidden="true">
                    <span class="h-2.5 w-2.5 rounded-full bg-google-blue"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-google-red"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-google-yellow"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-google-green"></span>
                </div>

                <p class="font-mono text-xs font-semibold tracking-wider text-ink-muted uppercase">Error 404</p>
                <h1 class="display-section mt-2 font-display font-bold text-ink">Page not found</h1>
                <p class="editorial-measure mt-3 font-sans text-base leading-relaxed text-ink-muted">
                    The page you requested does not exist, may have moved, or is currently private.
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <x-public.button variant="primary" :href="route('home')">Return home</x-public.button>
                    <x-public.button variant="secondary" :href="route('projects.index')">Browse projects</x-public.button>
                    <x-public.button variant="text" :href="route('contact.show')">Contact</x-public.button>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.app>
