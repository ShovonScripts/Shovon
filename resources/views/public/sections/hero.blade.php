@php
    $profile = $data['profile'] ?? null;
    $hasExperience = (bool) ($data['has_experience'] ?? false);
    $hasProjects = (bool) ($data['has_projects'] ?? false);
    $showSocialLinks = (bool) ($data['show_social_links'] ?? true);

    $name = $profile['full_name'] ?? 'Johirul Islam Shovon';
    $headline = $profile['headline'] ?? 'Full-Stack Digital Professional';
    $subheadline = $profile['subheadline'] ?? 'One Identity. Multiple Capabilities. A Complete Professional Journey.';
    $location = $profile['location'] ?? 'Dhaka, Bangladesh';
@endphp

<section class="border-b border-rule bg-paper py-12 md:py-24">
    <div class="editorial-container">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:items-end">
            <div class="{{ ! empty($profile['portrait_url']) ? 'md:col-span-8' : 'md:col-span-9' }}">
                <p class="font-sans text-xs font-semibold tracking-[0.14em] text-ink-muted uppercase">
                    {{ $location }}
                    @if (! empty($profile['availability']))
                        &middot; {{ $profile['availability'] }}
                    @endif
                </p>
                <h1 class="display-hero mt-3 font-display font-bold tracking-tight text-ink">
                    {{ $name }}
                </h1>
                <p class="mt-4 font-display text-2xl font-semibold text-accent md:text-3xl">
                    {{ $headline }}
                </p>
                <p class="editorial-measure mt-6 font-serif text-lg leading-relaxed text-ink-muted">
                    {{ $subheadline }}
                </p>

                @if (! empty($profile) || $hasExperience || $hasProjects)
                    <div class="mt-8 flex flex-wrap gap-3">
                        @if ($hasProjects)
                            <x-public.button variant="primary" :href="route('projects.index')">See Projects</x-public.button>
                        @endif
                        @if ($hasExperience)
                            <x-public.button :variant="$hasProjects ? 'secondary' : 'primary'" :href="route('experience')">View Experience</x-public.button>
                        @endif
                        @if (! empty($profile))
                            <x-public.button variant="secondary" :href="route('about')">About &amp; Journey</x-public.button>
                        @endif
                    </div>
                @endif
            </div>

            @if (! empty($profile['portrait_url']))
                <div class="md:col-span-4 md:flex md:justify-end">
                    <img
                        src="{{ $profile['portrait_url'] }}"
                        alt="{{ $profile['portrait_alt'] ?? $name }}"
                        width="320"
                        height="320"
                        fetchpriority="high"
                        decoding="async"
                        class="h-64 w-64 border border-rule object-cover md:h-72 md:w-72"
                    />
                </div>
            @elseif (! $hasExperience && ! $hasProjects)
                <div class="border-t border-rule pt-4 md:col-span-3 md:border-t-0 md:border-l md:pt-0 md:pl-6">
                    <p class="font-sans text-xs font-semibold tracking-[0.12em] text-ink-muted uppercase">
                        Platform Status
                    </p>
                    <p class="mt-2 font-serif text-base text-ink">
                        Foundation ready. Public records will appear here as they are published.
                    </p>
                </div>
            @endif
        </div>

        @if ($showSocialLinks && ! empty($profile['social_links']))
            <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 border-t border-rule pt-4 font-sans text-sm" aria-label="Social links">
                @foreach ($profile['social_links'] as $link)
                    <li>
                        <a
                            href="{{ $link['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[44px] items-center text-ink underline decoration-rule underline-offset-4 transition-colors duration-150 hover:text-accent hover:decoration-accent"
                        >
                            {{ ucfirst($link['platform']) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
