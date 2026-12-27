<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => request()->cookie('appearance') === 'dark'])>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="robots" content="noindex, nofollow" />
        <title>Temporarily unavailable — {{ config('app.name', 'SHOVON') }}</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
        <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}" />
        @vite(['resources/css/public.css', 'resources/js/public.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink antialiased">
        <main class="google-hero-surface flex min-h-screen items-center py-16">
            <div class="editorial-container">
                <div class="google-card max-w-2xl p-8 md:p-12">
                    <div class="mb-4 inline-flex items-center gap-1.5" aria-hidden="true">
                        <span class="h-2.5 w-2.5 rounded-full bg-google-blue"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-google-yellow"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-google-green"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-google-red"></span>
                    </div>

                    <p class="font-mono text-xs font-semibold tracking-wider text-ink-muted uppercase">Maintenance 503</p>
                    <h1 class="display-section mt-2 font-display font-bold text-ink">Back shortly</h1>
                    <p class="editorial-measure mt-3 font-sans text-base leading-relaxed text-ink-muted">
                        The site is briefly updating. Please refresh in a minute.
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <x-public.button variant="primary" href="/">Try again</x-public.button>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
