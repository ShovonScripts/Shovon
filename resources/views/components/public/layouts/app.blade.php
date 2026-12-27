@props([
    'title' => config('app.name', 'SHOVON'),
    'description' => 'Johirul Islam Shovon — Full-Stack Digital Professional in Dhaka, Bangladesh.',
    'navItems' => null,
    'noindex' => false,
    'canonical' => null,
    'previewBanner' => null,
])

@php
    $resolvedNav = $navItems ?? \App\ViewModels\PublicNavigation::items();
    $resolvedCanonical = $canonical ?? url()->current();
    $effectiveNoindex = $noindex || app()->environment('staging');
    $isDarkTheme = request()->cookie('appearance') === 'dark';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => $isDarkTheme])>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ $title }}</title>
        <meta name="description" content="{{ $description }}" />
        <link rel="canonical" href="{{ $resolvedCanonical }}" />
        <meta property="og:title" content="{{ $title }}" />
        <meta property="og:description" content="{{ $description }}" />
        <meta property="og:type" content="website" />
        <meta property="og:url" content="{{ $resolvedCanonical }}" />
        @if ($effectiveNoindex)
            <meta name="robots" content="noindex, nofollow" />
        @endif

        @vite(['resources/css/public.css', 'resources/js/public.js'])
        @stack('head')
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink antialiased selection:bg-accent-soft selection:text-ink">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:inline-flex focus:min-h-[44px] focus:items-center focus:rounded-full focus:border focus:border-accent focus:bg-paper focus:px-5 focus:py-2 focus:font-sans focus:text-sm focus:font-medium focus:text-accent-hover focus:shadow-lg"
        >
            Skip to main content
        </a>

        @if ($previewBanner)
            <div class="border-b border-accent/20 bg-accent-soft px-4 py-2 text-center font-sans text-xs font-semibold tracking-wide text-accent-hover" role="status">
                {{ $previewBanner }}
            </div>
        @endif

        <div class="flex min-h-screen flex-col">
            <x-public.masthead :items="$resolvedNav" />

            <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
                {{ $slot }}
            </main>

            <footer class="border-t border-rule bg-paper-muted">
                <div class="editorial-container py-10 md:py-12">
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:items-center">
                        <div class="md:col-span-6">
                            <a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5">
                                <span class="google-dot-cluster inline-flex items-center gap-1" aria-hidden="true">
                                    <span class="h-2.5 w-2.5 rounded-full bg-google-blue"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-google-red"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-google-yellow"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-google-green"></span>
                                </span>
                                <span class="font-display text-xl font-bold tracking-tight text-ink">SHOVON</span>
                            </a>
                            <p class="mt-2 font-sans text-sm text-ink-muted">
                                Johirul Islam Shovon — Full-Stack Digital Professional, Dhaka, Bangladesh.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 md:col-span-6 md:items-end">
                            @if (! empty($resolvedNav))
                                <div class="flex flex-wrap gap-1.5 font-sans text-sm font-medium text-ink-muted">
                                    @foreach ($resolvedNav as $item)
                                        <a
                                            href="{{ $item['href'] }}"
                                            class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full px-3.5 transition-colors hover:bg-surface-tonal hover:text-ink"
                                        >
                                            {{ $item['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                            <p class="border-t border-rule pt-3 font-mono text-xs text-ink-muted md:border-t-0 md:pt-0">
                                &copy; {{ date('Y') }} Johirul Islam Shovon
                            </p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
