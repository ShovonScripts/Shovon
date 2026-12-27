<x-public.layouts.app
    title="Resume — Johirul Islam Shovon"
    description="Targeted ATS-friendly resumes and downloadable PDF versions."
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    eyebrow="Curriculum Vitae"
                    title="Resumes"
                    subtitle="Each resume is generated as an immutable snapshot from a single verified profile."
                    as="h1"
                />
            </div>

            @if (empty($variants))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No public resume versions yet"
                        description="Downloadable resumes will appear here once published from Shovon Control Center."
                    />
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($variants as $index => $variant)
                        <article class="google-card flex h-full flex-col p-6 md:p-7" data-reveal data-reveal-delay="{{ ($index % 2) * 80 }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full bg-accent-soft px-3 py-1 font-mono text-xs font-semibold text-accent-hover">
                                    v{{ $variant['version'] }}
                                </span>
                                @if (! empty($variant['updated_at']))
                                    <span class="font-mono text-xs text-ink-muted">Updated {{ $variant['updated_at'] }}</span>
                                @endif
                            </div>

                            <h2 class="display-card mt-4 font-display font-bold text-ink">
                                {{ $variant['name'] }}
                            </h2>

                            @if (! empty($variant['headline']))
                                <p class="mt-1 font-sans text-sm font-medium text-accent-hover">
                                    {{ $variant['headline'] }}
                                </p>
                            @endif

                            @if (! empty($variant['summary']))
                                <p class="mt-3 flex-1 font-sans text-base leading-relaxed text-ink-muted">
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
