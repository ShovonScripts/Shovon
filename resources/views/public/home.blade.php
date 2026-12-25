@php
    $name = $profile['full_name'] ?? 'Johirul Islam Shovon';
    $headline = $profile['headline'] ?? 'Full-Stack Digital Professional';
    $location = $profile['location'] ?? 'Dhaka, Bangladesh';
@endphp

<x-public.layouts.app
    :title="$name.' — '.$headline"
    :description="$profile['short_bio'] ?? ($name.' — '.$headline.' in '.$location.'.')"
>
    @foreach ($sections as $section)
        @includeIf($section['partial'], ['data' => $section['data'], 'config' => $section['config']])
    @endforeach

    @if (! $hasAnyPublishedContent)
        <section class="bg-paper-muted py-12 md:py-16">
            <div class="editorial-container">
                <x-public.section-header eyebrow="Overview" title="Publishing in progress" />

                <div class="mt-8">
                    <x-public.empty-state
                        title="No published records yet"
                        description="Profile details, verified experience, evidence-linked skills, case studies, and downloadable resumes will be published directly from Shovon Control Center."
                    />
                </div>
            </div>
        </section>
    @endif
</x-public.layouts.app>
