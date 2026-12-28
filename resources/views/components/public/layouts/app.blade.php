@props([
    'title' => config('app.name', 'SHOVON'),
    'description' => 'Johirul Islam Shovon — Full-Stack Digital Professional in Dhaka, Bangladesh.',
    'navItems' => null,
    'pageKey' => null,
    'noindex' => false,
    'canonical' => null,
    'ogType' => null,
    'ogImage' => null,
    'ogImageAlt' => null,
    'publishedTime' => null,
    'modifiedTime' => null,
    'schemas' => [],
    'previewBanner' => null,
])

@php
    $resolvedNav = $navItems ?? \App\ViewModels\PublicNavigation::items();
    $resolvedFooterNav = $navItems ?? \App\ViewModels\PublicNavigation::footerItems();
    $seo = \App\Support\PublicSeo::resolve([
        'title' => $title,
        'description' => $description,
        'pageKey' => $pageKey,
        'canonical' => $canonical,
        'noindex' => (bool) $noindex,
        'ogType' => $ogType,
        'ogImage' => $ogImage,
        'ogImageAlt' => $ogImageAlt,
        'publishedTime' => $publishedTime,
        'modifiedTime' => $modifiedTime,
        'schemas' => $schemas,
    ]);
    $isDarkTheme = request()->cookie('appearance') === 'dark';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => $isDarkTheme])>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ $seo['title'] }}</title>
        <meta name="description" content="{{ $seo['description'] }}" />
        @if (! empty($seo['author']))
            <meta name="author" content="{{ $seo['author'] }}" />
        @endif
        <meta name="robots" content="{{ $seo['robots'] }}" />
        <link rel="canonical" href="{{ $seo['canonical'] }}" />
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
        <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}" />

        <meta property="og:site_name" content="{{ $seo['siteName'] }}" />
        <meta property="og:locale" content="en_US" />
        <meta property="og:type" content="{{ $seo['ogType'] }}" />
        <meta property="og:title" content="{{ $seo['title'] }}" />
        <meta property="og:description" content="{{ $seo['description'] }}" />
        <meta property="og:url" content="{{ $seo['canonical'] }}" />
        @if (! empty($seo['ogImage']))
            <meta property="og:image" content="{{ $seo['ogImage'] }}" />
            @if (! empty($seo['ogImageAlt']))
                <meta property="og:image:alt" content="{{ $seo['ogImageAlt'] }}" />
            @endif
        @endif
        @if (! empty($seo['publishedTime']))
            <meta property="article:published_time" content="{{ $seo['publishedTime'] }}" />
        @endif
        @if (! empty($seo['modifiedTime']))
            <meta property="article:modified_time" content="{{ $seo['modifiedTime'] }}" />
        @endif

        <meta name="twitter:card" content="{{ $seo['twitterCard'] }}" />
        <meta name="twitter:title" content="{{ $seo['title'] }}" />
        <meta name="twitter:description" content="{{ $seo['description'] }}" />
        @if (! empty($seo['ogImage']))
            <meta name="twitter:image" content="{{ $seo['ogImage'] }}" />
            @if (! empty($seo['ogImageAlt']))
                <meta name="twitter:image:alt" content="{{ $seo['ogImageAlt'] }}" />
            @endif
        @endif

        @if (! empty($seo['jsonLd']))
            <script type="application/ld+json">{!! $seo['jsonLd'] !!}</script>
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
            <div class="print-hidden border-b border-accent/20 bg-accent-soft px-4 py-2 text-center font-sans text-xs font-semibold tracking-wide text-accent-hover" role="status">
                {{ $previewBanner }}
            </div>
        @endif

        <div class="flex min-h-screen flex-col">
            <x-public.masthead
                :items="$resolvedNav"
                :brand="$seo['siteName']"
                :logo="$seo['siteLogo']"
                :logo-dark="$seo['siteLogoDark']"
            />

            <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
                {{ $slot }}
            </main>

            <footer class="print-hidden border-t border-rule bg-paper-muted">
                <div class="editorial-container py-10 md:py-12">
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:items-center">
                        <div class="md:col-span-6">
                            <a href="{{ route('home') }}" class="group inline-flex min-h-[44px] items-center gap-2.5">
                                @if (! empty($seo['siteLogo']) || ! empty($seo['siteLogoDark']))
                                    @if (! empty($seo['siteLogo']) && ! empty($seo['siteLogoDark']))
                                        <img
                                            src="{{ $seo['siteLogo'] }}"
                                            alt="{{ $seo['siteName'] }}"
                                            class="block h-8 w-auto max-w-[180px] object-contain dark:hidden"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                        <img
                                            src="{{ $seo['siteLogoDark'] }}"
                                            alt="{{ $seo['siteName'] }}"
                                            class="hidden h-8 w-auto max-w-[180px] object-contain dark:block"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                    @else
                                        <img
                                            src="{{ $seo['siteLogo'] ?? $seo['siteLogoDark'] }}"
                                            alt="{{ $seo['siteName'] }}"
                                            class="h-8 w-auto max-w-[180px] object-contain"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                    @endif
                                @else
                                    <span class="google-dot-cluster inline-flex items-center gap-1" aria-hidden="true">
                                        <span class="h-2.5 w-2.5 rounded-full bg-google-blue"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-google-red"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-google-yellow"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-google-green"></span>
                                    </span>
                                    <span class="font-display text-xl font-bold tracking-tight text-ink">{{ $seo['siteName'] }}</span>
                                @endif
                            </a>
                            <p class="mt-2 font-sans text-sm text-ink-muted">
                                {{ $seo['footerTagline'] }}
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 md:col-span-6 md:items-end">
                            @if (! empty($resolvedFooterNav))
                                <div class="flex flex-wrap gap-1.5 font-sans text-sm font-medium text-ink-muted">
                                    @foreach ($resolvedFooterNav as $item)
                                        <a
                                            href="{{ $item['href'] }}"
                                            @if (! empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif
                                            class="google-pill-interactive inline-flex min-h-[44px] items-center rounded-full px-3.5 transition-colors hover:bg-surface-tonal hover:text-ink"
                                        >
                                            {{ $item['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                            <div class="flex w-full items-center justify-between gap-4 border-t border-rule pt-3 font-mono text-xs text-ink-muted md:w-auto md:justify-end md:border-t-0 md:pt-0">
                                <span>&copy; {{ date('Y') }} Johirul Islam Shovon</span>
                                <a
                                    href="#main-content"
                                    onclick="window.scrollTo({ top: 0, behavior: 'smooth' }); return false;"
                                    class="inline-flex min-h-[32px] items-center gap-1 rounded-full px-2.5 font-sans text-xs font-medium text-ink-muted transition-colors hover:bg-surface-tonal hover:text-ink"
                                >
                                    <span>Back to top</span>
                                    <span aria-hidden="true">&uarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
