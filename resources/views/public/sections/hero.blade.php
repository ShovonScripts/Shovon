@php
    $profile = $data['profile'] ?? null;
    $hasResume = (bool) ($data['has_resume'] ?? false);
    $hasExperience = (bool) ($data['has_experience'] ?? false);
    $hasProjects = (bool) ($data['has_projects'] ?? false);
    $showSocialLinks = (bool) ($data['show_social_links'] ?? true);

    $name = $profile['full_name'] ?? 'Johirul Islam Shovon';
    $headline = $profile['headline'] ?? 'Full-Stack Digital Professional';
    $subheadline = $profile['subheadline'] ?? 'One Identity. Multiple Capabilities. A Complete Professional Journey.';
    $location = $profile['location'] ?? 'Dhaka, Bangladesh';
@endphp

<section class="google-hero-surface border-b border-rule bg-paper py-14 md:py-24">
    <div class="editorial-container">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12 md:items-center">
            <div class="{{ (! empty($profile['portrait_url']) || (! $hasExperience && ! $hasProjects)) ? 'md:col-span-8' : 'md:col-span-10' }} google-hero-stagger">
                <div class="inline-flex items-center gap-2 rounded-full border border-rule bg-paper px-4 py-1.5 font-sans text-xs font-medium text-ink-muted shadow-xs">
                    <span class="h-2 w-2 rounded-full {{ ! empty($profile['availability']) ? 'bg-google-green' : 'bg-google-blue' }}" aria-hidden="true"></span>
                    <span>
                        {{ $location }}
                        @if (! empty($profile['availability']))
                            &middot; {{ $profile['availability'] }}
                        @endif
                    </span>
                </div>

                <h1 class="display-hero mt-5 font-display font-bold text-ink">
                    {{ $name }}
                </h1>

                <p class="mt-4 font-display text-2xl font-semibold tracking-tight text-accent-hover md:text-3xl">
                    {{ $headline }}
                </p>

                <p class="editorial-measure mt-5 font-sans text-lg leading-relaxed text-ink-muted">
                    {{ $subheadline }}
                </p>

                @if (! empty($profile) || $hasResume || $hasExperience || $hasProjects)
                    @php
                        $primaryCta = match (true) {
                            $hasResume => ['label' => 'View Resume', 'href' => route('resume.index')],
                            $hasProjects => ['label' => 'See Projects', 'href' => route('projects.index')],
                            $hasExperience => ['label' => 'View Experience', 'href' => route('experience')],
                            default => ['label' => 'About & Journey', 'href' => route('about')],
                        };

                        $secondaryCta = match (true) {
                            $hasResume && $hasProjects => ['label' => 'See Projects', 'href' => route('projects.index')],
                            $hasResume && $hasExperience => ['label' => 'View Experience', 'href' => route('experience')],
                            $hasProjects && $hasExperience => ['label' => 'View Experience', 'href' => route('experience')],
                            ! empty($profile) && $primaryCta['href'] !== route('about') => ['label' => 'About & Journey', 'href' => route('about')],
                            default => null,
                        };
                    @endphp
                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-public.button variant="primary" :href="$primaryCta['href']">
                            {{ $primaryCta['label'] }}
                        </x-public.button>
                        @if ($secondaryCta)
                            <x-public.button variant="secondary" :href="$secondaryCta['href']">
                                {{ $secondaryCta['label'] }} &rarr;
                            </x-public.button>
                        @endif
                    </div>
                @endif
            </div>

            @if (! empty($profile['portrait_url']))
                <div class="md:col-span-4 md:flex md:justify-end">
                    <div class="google-card overflow-hidden p-2">
                        <picture>
                            @if (! empty($profile['portrait_webp_url']))
                                <source srcset="{{ $profile['portrait_webp_url'] }}" type="image/webp" />
                            @endif
                            <img
                                src="{{ $profile['portrait_url'] }}"
                                alt="{{ $profile['portrait_alt'] ?? $name }}"
                                width="320"
                                height="320"
                                fetchpriority="high"
                                decoding="async"
                                class="aspect-square w-full max-w-[260px] rounded-2xl object-cover md:max-w-[288px]"
                            />
                        </picture>
                    </div>
                </div>
            @elseif (! $hasExperience && ! $hasProjects)
                <div class="google-card p-6 md:col-span-4">
                    <div class="mb-3 inline-flex items-center gap-1.5" aria-hidden="true">
                        <span class="h-2 w-2 rounded-full bg-google-blue"></span>
                        <span class="h-2 w-2 rounded-full bg-google-red"></span>
                        <span class="h-2 w-2 rounded-full bg-google-yellow"></span>
                        <span class="h-2 w-2 rounded-full bg-google-green"></span>
                    </div>
                    <p class="font-sans text-xs font-semibold tracking-wider text-ink-muted uppercase">
                        Platform Status
                    </p>
                    <p class="mt-2 font-sans text-sm leading-relaxed text-ink">
                        Foundation ready. Public records will appear here as they are published.
                    </p>
                </div>
            @endif
        </div>

        @if ($showSocialLinks && ! empty($profile['social_links']))
            <ul class="mt-10 flex flex-wrap gap-2.5 border-t border-rule pt-6 font-sans text-sm" aria-label="Social links">
                @foreach ($profile['social_links'] as $link)
                    <li>
                        <a
                            href="{{ $link['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="google-pill-interactive inline-flex min-h-[44px] items-center gap-2 rounded-full border border-rule bg-paper px-4 font-medium text-ink hover:border-accent/40 hover:bg-accent-soft hover:text-accent-hover"
                        >
                            <span>{{ ucfirst($link['platform']) }}</span>
                            <span class="text-xs text-ink-muted" aria-hidden="true">&nearr;</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
