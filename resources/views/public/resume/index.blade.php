<x-public.layouts.app
    title="Resume — Johirul Islam Shovon"
    description="Targeted ATS-friendly resumes and downloadable PDF versions."
>
    <section class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="Curriculum Vitae"
                title="Resumes"
                subtitle="Each resume is generated as an immutable snapshot from a single verified profile."
                as="h1"
            />

            @if (empty($variants))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No public resume versions yet"
                        description="Downloadable resumes will appear here once published from Shovon Control Center."
                    />
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($variants as $variant)
                        <article class="flex h-full flex-col border border-rule bg-paper p-6">
                            <div class="flex items-center justify-between gap-2 border-b border-rule pb-3 font-mono text-xs text-ink-muted">
                                <span>v{{ $variant['version'] }}</span>
                                @if (! empty($variant['updated_at']))
                                    <span>Updated {{ $variant['updated_at'] }}</span>
                                @endif
                            </div>

                            <h2 class="display-card mt-4 font-display font-bold tracking-tight text-ink">
                                {{ $variant['name'] }}
                            </h2>

                            @if (! empty($variant['headline']))
                                <p class="mt-1 font-sans text-sm font-medium text-accent">
                                    {{ $variant['headline'] }}
                                </p>
                            @endif

                            @if (! empty($variant['summary']))
                                <p class="mt-3 flex-1 font-serif text-base leading-relaxed text-ink-muted">
                                    {{ $variant['summary'] }}
                                </p>
                            @endif

                            <div class="mt-6 flex flex-wrap gap-3 border-t border-rule pt-4">
                                <x-public.button variant="primary" :href="$variant['download_url']">Download PDF</x-public.button>
                                <x-public.button variant="secondary" :href="$variant['view_url']">View online</x-public.button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
