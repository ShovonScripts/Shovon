<x-public.layouts.app
    title="Resume — Johirul Islam Shovon"
    description="Targeted ATS-friendly resumes and downloadable PDF versions."
>
    @php
        $accentPalette = [
            ['dot' => 'bg-google-blue', 'soft' => 'bg-google-blue-soft', 'iconText' => 'text-accent', 'hoverBorder' => 'hover:border-google-blue/45'],
            ['dot' => 'bg-google-green', 'soft' => 'bg-google-green-soft', 'iconText' => 'text-google-green', 'hoverBorder' => 'hover:border-google-green/45'],
            ['dot' => 'bg-google-yellow', 'soft' => 'bg-google-yellow-soft', 'iconText' => 'text-google-yellow', 'hoverBorder' => 'hover:border-google-yellow/55'],
            ['dot' => 'bg-google-red', 'soft' => 'bg-google-red-soft', 'iconText' => 'text-google-red', 'hoverBorder' => 'hover:border-google-red/45'],
        ];
        $variantCount = count($variants);
    @endphp

    <section class="google-hero-surface border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <div class="google-hero-stagger">
                <x-public.section-header
                    eyebrow="Curriculum Vitae"
                    title="Resumes"
                    subtitle="Each resume is generated as an immutable snapshot from a single verified profile."
                    as="h1"
                />

                @if ($variantCount > 0)
                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                            <span class="h-1.5 w-1.5 rounded-full bg-google-blue" aria-hidden="true"></span>
                            <strong class="font-semibold text-ink">{{ $variantCount }}</strong> {{ \Illuminate\Support\Str::plural('version', $variantCount) }} available
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper/80 px-3.5 py-1.5 font-mono text-xs text-ink-muted">
                            <span class="h-1.5 w-1.5 rounded-full bg-google-green" aria-hidden="true"></span>
                            ATS-friendly PDF &amp; web view
                        </span>
                    </div>
                @endif
            </div>

            @if (empty($variants))
                <div class="mt-8">
                    <x-public.empty-state
                        title="No public resume versions yet"
                        description="Downloadable resumes will appear here once published from Shovon Control Center."
                    />
                </div>
            @else
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($variants as $index => $variant)
                        @php
                            $accent = $accentPalette[$index % count($accentPalette)];
                        @endphp

                        <article class="google-card group flex h-full flex-col p-6 md:p-7 {{ $accent['hoverBorder'] }}" data-reveal data-reveal-delay="{{ ($index % 2) * 70 }}">
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl {{ $accent['soft'] }} {{ $accent['iconText'] }}" aria-hidden="true">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6M8 13h8M8 17h6" />
                                            </svg>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 rounded-full {{ $accent['soft'] }} px-3 py-1 font-mono text-xs font-semibold text-ink">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $accent['dot'] }}" aria-hidden="true"></span>
                                            v{{ $variant['version'] }}
                                        </span>
                                    </div>

                                    @if (! empty($variant['updated_at']))
                                        <span class="rounded-full bg-paper-muted px-2.5 py-0.5 font-mono text-[11px] font-medium text-ink-muted">
                                            Updated {{ $variant['updated_at'] }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="display-card mt-5 font-display font-bold text-ink">
                                    <a href="{{ $variant['view_url'] }}" class="transition-colors duration-200 group-hover:text-accent-hover">
                                        {{ $variant['name'] }}
                                    </a>
                                </h2>

                                @if (! empty($variant['headline']))
                                    <p class="mt-1.5 font-sans text-sm font-medium text-accent-hover">
                                        {{ $variant['headline'] }}
                                    </p>
                                @endif

                                @if (! empty($variant['summary']))
                                    <p class="mt-3 font-sans text-sm leading-relaxed text-ink-muted md:text-[15px]">
                                        {{ $variant['summary'] }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-rule/80 pt-4">
                                <x-public.button variant="primary" :href="$variant['download_url']">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0-4-4m4 4 4-4M4 19h16" />
                                    </svg>
                                    <span>Download PDF</span>
                                </x-public.button>
                                <x-public.button variant="secondary" :href="$variant['view_url']">
                                    <span>View online</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </x-public.button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public.layouts.app>
