@php
    $navItems = [
        ['label' => 'About', 'href' => '#typography', 'active' => false],
        ['label' => 'Expertise', 'href' => '#indicators', 'active' => false],
        ['label' => 'Projects', 'href' => '#cards', 'active' => true],
        ['label' => 'Experience', 'href' => '#timeline', 'active' => false],
        ['label' => 'Contact', 'href' => '#forms', 'active' => false],
    ];
@endphp

<x-public.layouts.app
    title="Design System Styleguide — SHOVON"
    description="Local/testing visual specimen for the Google Material Design 3 system defined in docs/05-design-system.md."
    :nav-items="$navItems"
>
    {{-- Masthead Hero --}}
    <section class="google-hero-surface border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container google-hero-stagger">
            <span class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper px-3.5 py-1 font-sans text-xs font-semibold text-accent-hover shadow-xs">
                <span class="h-2 w-2 rounded-full bg-google-blue" aria-hidden="true"></span>
                Local &amp; Testing Specimen Only
            </span>
            <h1 class="display-hero mt-4 font-display font-bold text-ink">
                Google Material Design System
            </h1>
            <p class="editorial-measure mt-4 font-sans text-lg leading-relaxed text-ink-muted">
                This page uses obviously fake sample labels (<span class="font-mono text-sm">Sample Project A</span>,
                <span class="font-mono text-sm">Sample Organization</span>) to verify colour tokens, self-hosted typography,
                12-column grid spacing, smooth Material motion, and Blade components across 360&nbsp;px, 768&nbsp;px, and 1280&nbsp;px.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <x-public.button variant="primary" href="#cards">Primary Action</x-public.button>
                <x-public.button variant="secondary" href="#forms">Secondary Action</x-public.button>
                <x-public.button variant="text" href="{{ route('home') }}">Back to Home &rarr;</x-public.button>
            </div>
        </div>
    </section>

    {{-- Colour Tokens --}}
    <section class="border-b border-rule bg-paper-muted py-14 md:py-20">
        <div class="editorial-container">
            <x-public.section-header eyebrow="01 / Colour Tokens" title="Google Material Design 3 palette" />

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="google-card p-3">
                    <div class="h-16 rounded-2xl border border-rule bg-ink"></div>
                    <p class="mt-2.5 font-mono text-xs font-medium text-ink">ink</p>
                    <p class="font-sans text-xs text-ink-muted">Primary text</p>
                </div>
                <div class="google-card p-3">
                    <div class="h-16 rounded-2xl border border-rule bg-paper"></div>
                    <p class="mt-2.5 font-mono text-xs font-medium text-ink">paper</p>
                    <p class="font-sans text-xs text-ink-muted">Surface</p>
                </div>
                <div class="google-card p-3">
                    <div class="h-16 rounded-2xl border border-rule bg-paper-muted"></div>
                    <p class="mt-2.5 font-mono text-xs font-medium text-ink">paper-muted</p>
                    <p class="font-sans text-xs text-ink-muted">Tonal bands</p>
                </div>
                <div class="google-card p-3">
                    <div class="h-16 rounded-2xl border border-rule bg-accent"></div>
                    <p class="mt-2.5 font-mono text-xs font-medium text-ink">accent</p>
                    <p class="font-sans text-xs text-ink-muted">Google Blue actions</p>
                </div>
                <div class="google-card p-3">
                    <div class="grid h-16 grid-cols-4 overflow-hidden rounded-2xl border border-rule">
                        <div class="bg-google-blue"></div>
                        <div class="bg-google-red"></div>
                        <div class="bg-google-yellow"></div>
                        <div class="bg-google-green"></div>
                    </div>
                    <p class="mt-2.5 font-mono text-xs font-medium text-ink">google-4</p>
                    <p class="font-sans text-xs text-ink-muted">Brand spectrum</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Typography --}}
    <section id="typography" class="border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="02 / Typography"
                title="Self-hosted type hierarchy"
                subtitle="Plus Jakarta Sans for geometric headlines, Inter for body and UI controls, Hind Siliguri for Bangla, and JetBrains Mono for code and data."
            />

            <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="google-card p-6 md:col-span-7 md:p-8">
                    <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Display — Plus Jakarta Sans</p>
                    <p class="display-section mt-2 font-display font-bold text-ink">Clarity, warmth, and precision in motion.</p>

                    <p class="mt-6 font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Body — Inter (16–18 px)</p>
                    <p class="editorial-measure mt-2 font-sans text-base leading-relaxed text-ink-muted">
                        Google-inspired layouts rely on generous whitespace, crisp rounded surfaces, and approachable
                        geometric sans-serif typography so long case studies remain effortless to scan and read.
                    </p>

                    <p class="mt-6 font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Bangla — Hind Siliguri</p>
                    <p class="editorial-measure mt-2 font-bangla text-lg leading-relaxed text-ink">
                        বাংলা ফন্ট পরীক্ষা: একটি সুসংগঠিত ও স্পষ্ট টাইপোগ্রাফি নমুনা।
                    </p>
                </div>

                <div class="google-card p-6 md:col-span-5 md:p-8">
                    <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">UI — Inter Pills</p>
                    <p class="mt-2 font-sans text-sm text-ink-muted">Navigation labels, form fields, buttons, and metadata.</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <x-public.tag>Sample Tag A</x-public.tag>
                        <x-public.tag>Sample Tag B</x-public.tag>
                        <x-public.tag>Sample Tag C</x-public.tag>
                    </div>

                    <p class="mt-6 font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Data — JetBrains Mono</p>
                    <p class="mt-2 rounded-xl border border-rule bg-paper-muted px-3.5 py-2.5 font-mono text-sm text-ink">
                        Sample Period: 202X — 202Y · Version 1.0
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Project & Evidence Cards --}}
    <section id="cards" class="border-b border-rule bg-paper-muted py-14 md:py-20">
        <div class="editorial-container">
            <x-public.section-header eyebrow="03 / Cards &amp; Grid" title="Project and evidence cards" />

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-public.project-card
                        category="Sample Category"
                        period="Sample Period"
                        title="Sample Project A"
                        outcome="Placeholder one-line outcome used strictly for verifying card alignment, rounded corners, and hover elevation."
                        :tags="['Sample Tech 1', 'Sample Tech 2', 'Sample Tech 3']"
                        href="#cards"
                    />
                </div>
                <div class="md:col-span-6">
                    <x-public.project-card
                        category="Sample Category"
                        period="Sample Period"
                        title="Sample Project B"
                        outcome="A second placeholder card demonstrating equal card height across the 12-column grid."
                        :tags="['Sample Tech 4', 'Sample Tech 5']"
                        href="#cards"
                    />
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-3">
                <x-public.evidence-card
                    type="Sample Project"
                    meta="Sample Meta"
                    title="Sample Evidence A"
                    note="Demonstrates how evidence items reference linked records."
                    href="#cards"
                />
                <x-public.evidence-card
                    type="Sample Certification"
                    meta="Sample Meta"
                    title="Sample Evidence B"
                    note="Crisp Material 3 elevation with hairline border."
                />
                <x-public.evidence-card
                    type="Sample Achievement"
                    meta="Sample Meta"
                    title="Sample Evidence C"
                    note="Consistent pill label and mono metadata."
                />
            </div>
        </div>
    </section>

    {{-- Level Indicators --}}
    <section id="indicators" class="border-b border-rule bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="04 / Indicators"
                title="Honest 4-segment level scale"
                subtitle="Levels always pair a label and definition with 4 discrete pill segments — never percentage bars."
            />

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="google-card p-6">
                    <x-public.level-indicator
                        :level="1"
                        label="Working knowledge"
                        definition="Can complete defined tasks with references"
                    />
                </div>
                <div class="google-card p-6">
                    <x-public.level-indicator
                        :level="2"
                        label="Intermediate"
                        definition="Delivers ordinary work independently"
                    />
                </div>
                <div class="google-card p-6">
                    <x-public.level-indicator
                        :level="3"
                        label="Advanced"
                        definition="Handles complex work and design choices"
                    />
                </div>
                <div class="google-card p-6">
                    <x-public.level-indicator
                        :level="4"
                        label="Expert"
                        definition="Deep, proven over years; others rely on the judgement"
                    />
                </div>
            </div>
        </div>
    </section>

    {{-- Timeline --}}
    <section id="timeline" class="border-b border-rule bg-paper-muted py-14 md:py-20">
        <div class="editorial-container">
            <x-public.section-header eyebrow="05 / Timeline" title="Responsive experience entry" />

            <div class="mt-8 space-y-5">
                <x-public.timeline-entry
                    period="Sample Dates"
                    location="Sample Location"
                    title="Sample Role Title"
                    organization="Sample Organization"
                    summary="Placeholder summary text to verify the 3/9 column split on desktop and single-column stacking at 360 px."
                    :items="['Sample responsibility line one.', 'Sample outcome placeholder line two.']"
                    :is-current="true"
                />
                <x-public.timeline-entry
                    period="Sample Dates"
                    location="Sample Location"
                    title="Sample Earlier Role"
                    organization="Sample Organization B"
                    summary="Second timeline entry in a smooth Material card."
                />
            </div>
        </div>
    </section>

    {{-- Forms, Pagination, Empty State --}}
    <section id="forms" class="bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <x-public.section-header eyebrow="06 / Controls &amp; States" title="Forms, pagination, and empty state" />

            <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-12">
                <form class="google-card space-y-4 p-6 md:col-span-6 md:p-8" action="#forms" method="get">
                    <x-public.form-field
                        name="sample_name"
                        label="Sample Name"
                        placeholder="Enter sample text"
                        :required="true"
                        hint="Helper text displayed with subtle contrast."
                    />
                    <x-public.form-field
                        name="sample_email"
                        label="Sample Email (Error state)"
                        type="email"
                        value="invalid-example"
                        error="Please enter a valid email address."
                    />
                    <x-public.form-field
                        name="sample_message"
                        label="Sample Message"
                        type="textarea"
                        placeholder="Sample textarea input"
                    />
                    <x-public.button type="submit" variant="primary">Submit Sample</x-public.button>
                </form>

                <div class="space-y-6 md:col-span-6">
                    <x-public.empty-state
                        title="Sample Empty State"
                        description="Shown whenever a section or filtered list has no published content."
                    >
                        <x-public.button variant="secondary" href="#forms">Reset Filter</x-public.button>
                    </x-public.empty-state>

                    <x-public.pagination
                        :current-page="2"
                        :last-page="4"
                        prev-url="#forms"
                        next-url="#forms"
                        :pages="[
                            ['number' => 1, 'url' => '#forms', 'current' => false],
                            ['number' => 2, 'url' => '#forms', 'current' => true],
                            ['number' => 3, 'url' => '#forms', 'current' => false],
                            ['number' => 4, 'url' => '#forms', 'current' => false],
                        ]"
                    />
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.app>
