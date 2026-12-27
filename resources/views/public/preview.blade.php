<x-public.layouts.app
    :title="'Preview: '.$title.' — SHOVON'"
    :noindex="true"
    :preview-banner="$isPublic ? 'Preview mode — currently publicly visible ('.$statusLabel.')' : 'Preview mode — not publicly visible ('.$statusLabel.')'"
>
    <section class="google-hero-surface bg-paper py-14 md:py-20">
        <div class="editorial-container">
            <x-public.section-header :eyebrow="$eyebrow" :title="$title" :subtitle="$subtitle" as="h1" />

            <div class="mt-8">
                <x-public.timeline-entry
                    :period="$meta ?: '—'"
                    :location="$location"
                    :title="$title"
                    :organization="$subtitle ?: '—'"
                    :summary="$body"
                    :logo="$logo ?? null"
                    :campus="$campus ?? null"
                    :items="$bullets"
                />
            </div>

            <div class="mt-8 border-t border-rule pt-6">
                <x-public.button variant="secondary" href="{{ route('control.dashboard') }}">
                    &larr; Back to Control Center
                </x-public.button>
            </div>
        </div>
    </section>
</x-public.layouts.app>
