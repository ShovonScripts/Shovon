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
    description="Local/testing visual specimen for the editorial design system defined in docs/05-design-system.md."
    :nav-items="$navItems"
>
    {{-- Masthead Hero --}}
    <section class="border-b border-rule bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <p class="font-sans text-xs font-semibold tracking-[0.14em] text-accent uppercase">
                Local &amp; Testing Specimen Only
            </p>
            <h1 class="display-hero mt-3 font-display font-bold tracking-tight text-ink">
                Editorial Design System
            </h1>
            <p class="editorial-measure mt-4 font-serif text-lg leading-relaxed text-ink-muted">
                This page uses obviously fake sample labels (<span class="font-mono text-sm">Sample Project A</span>,
                <span class="font-mono text-sm">Sample Organization</span>) to verify colour tokens, self-hosted typography,
                12-column grid spacing, and Blade components across 360&nbsp;px, 768&nbsp;px, and 1280&nbsp;px.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-public.button variant="primary" href="#cards">Primary Action</x-public.button>
                <x-public.button variant="secondary" href="#forms">Secondary Action</x-public.button>
                <x-public.button variant="text" href="{{ route('home') }}">Back to Home &rarr;</x-public.button>
            </div>
        </div>
    </section>

    {{-- Colour Tokens --}}
    <section class="bg-paper-muted py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header eyebrow="01 / Colour Tokens" title="Six-token broadsheet palette" />

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
                <div class="border border-rule bg-paper p-3">
                    <div class="h-16 border border-rule bg-ink"></div>
                    <p class="mt-2 font-mono text-xs font-medium text-ink">ink</p>
                    <p class="font-sans text-xs text-ink-muted">Text, heavy rules</p>
                </div>
                <div class="border border-rule bg-paper p-3">
                    <div class="h-16 border border-rule bg-paper"></div>
                    <p class="mt-2 font-mono text-xs font-medium text-ink">paper</p>
                    <p class="font-sans text-xs text-ink-muted">Background</p>
                </div>
                <div class="border border-rule bg-paper p-3">
                    <div class="h-16 border border-rule bg-paper-muted"></div>
                    <p class="mt-2 font-mono text-xs font-medium text-ink">paper-muted</p>
                    <p class="font-sans text-xs text-ink-muted">Alternate bands</p>
                </div>
                <div class="border border-rule bg-paper p-3">
                    <div class="h-16 border border-rule bg-ink-muted"></div>
                    <p class="mt-2 font-mono text-xs font-medium text-ink">ink-muted</p>
                    <p class="font-sans text-xs text-ink-muted">Secondary text</p>
                </div>
                <div class="border border-rule bg-paper p-3">
                    <div class="h-16 border border-rule bg-rule"></div>
                    <p class="mt-2 font-mono text-xs font-medium text-ink">rule</p>
                    <p class="font-sans text-xs text-ink-muted">Hairlines</p>
                </div>
                <div class="border border-rule bg-paper p-3">
                    <div class="h-16 border border-rule bg-accent"></div>
                    <p class="mt-2 font-mono text-xs font-medium text-ink">accent</p>
                    <p class="font-sans text-xs text-ink-muted">Links, key actions</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Typography --}}
    <section id="typography" class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="02 / Typography"
                title="Self-hosted type hierarchy"
                subtitle="Playfair Display for headlines, Source Serif 4 for long text, Inter for labels and controls, Hind Siliguri for Bangla, and JetBrains Mono for code and data."
            />

            <div class="mt-8 grid grid-cols-1 gap-8 border-t border-rule pt-8 md:grid-cols-12">
                <div class="md:col-span-7">
                    <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Display — Playfair Display</p>
                    <p class="display-section mt-2 font-display font-bold text-ink">Strong hierarchy through type, not effects.</p>

                    <p class="mt-6 font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Body — Source Serif 4 (17–18 px)</p>
                    <p class="editorial-measure mt-2 font-serif text-[1.0625rem] leading-[1.6] text-ink">
                        Editorial layouts rely on proportion, hairline rules, and generous whitespace. Paragraphs stay
                        between sixty and seventy-five characters per line so long case studies remain comfortable to read
                        on both mobile and desktop screens.
                    </p>

                    <p class="mt-6 font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Bangla — Hind Siliguri</p>
                    <p class="editorial-measure mt-2 font-bangla text-lg leading-relaxed text-ink">
                        বাংলা ফন্ট পরীক্ষা: একটি সুসংগঠিত ও স্পষ্ট টাইপোগ্রাফি নমুনা।
                    </p>
                </div>

                <div class="border-t border-rule pt-6 md:col-span-5 md:border-t-0 md:border-l md:pt-0 md:pl-8">
                    <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">UI — Inter</p>
                    <p class="mt-2 font-sans text-sm text-ink-muted">Navigation labels, form fields, buttons, and metadata.</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <x-public.tag>Sample Tag A</x-public.tag>
                        <x-public.tag>Sample Tag B</x-public.tag>
                        <x-public.tag>Sample Tag C</x-public.tag>
                    </div>

                    <p class="mt-6 font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">Data — JetBrains Mono</p>
                    <p class="mt-2 border border-rule bg-paper-muted px-3 py-2 font-mono text-sm text-ink">
                        Sample Period: 202X — 202Y · Version 1.0
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Project & Evidence Cards --}}
    <section id="cards" class="bg-paper-muted py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header eyebrow="03 / Cards &amp; Grid" title="Project and evidence cards" />

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-public.project-card
                        category="Sample Category"
                        period="Sample Period"
                        title="Sample Project A"
                        outcome="Placeholder one-line outcome used strictly for verifying card alignment and typographic measure."
                        :tags="['Sample Tech 1', 'Sample Tech 2', 'Sample Tech 3']"
                        href="#cards"
                    />
                </div>
                <div class="md:col-span-6">
                    <x-public.project-card
                        category="Sample Category"
                        period="Sample Period"
                        title="Sample Project B"
                        outcome="A second placeholder card demonstrating equal border height across the 12-column grid."
                        :tags="['Sample Tech 4', 'Sample Tech 5']"
                        href="#cards"
                    />
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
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
                    note="Clean hairline border with zero shadow."
                />
                <x-public.evidence-card
                    type="Sample Achievement"
                    meta="Sample Meta"
                    title="Sample Evidence C"
                    note="Consistent uppercase label and mono metadata."
                />
            </div>
        </div>
    </section>

    {{-- Level Indicators --}}
    <section id="indicators" class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header
                eyebrow="04 / Indicators"
                title="Honest 4-segment level scale"
                subtitle="Levels always pair a label and definition with 4 discrete segments — never percentage bars."
            />

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="border border-rule bg-paper p-5">
                    <x-public.level-indicator
                        :level="1"
                        label="Working knowledge"
                        definition="Can complete defined tasks with references"
                    />
                </div>
                <div class="border border-rule bg-paper p-5">
                    <x-public.level-indicator
                        :level="2"
                        label="Intermediate"
                        definition="Delivers ordinary work independently"
                    />
                </div>
                <div class="border border-rule bg-paper p-5">
                    <x-public.level-indicator
                        :level="3"
                        label="Advanced"
                        definition="Handles complex work and design choices"
                    />
                </div>
                <div class="border border-rule bg-paper p-5">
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
    <section id="timeline" class="bg-paper-muted py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header eyebrow="05 / Timeline" title="Responsive experience entry" />

            <div class="mt-6">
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
                    summary="Second timeline entry separated only by a hairline rule."
                />
            </div>
        </div>
    </section>

    {{-- Forms, Pagination, Empty State --}}
    <section id="forms" class="bg-paper py-12 md:py-16">
        <div class="editorial-container">
            <x-public.section-header eyebrow="06 / Controls &amp; States" title="Forms, pagination, and empty state" />

            <div class="mt-8 grid grid-cols-1 gap-8 md:grid-cols-12">
                <form class="space-y-4 md:col-span-6" action="#forms" method="get">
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
