<?php

namespace App\Support;

use App\Enums\Visibility;
use App\Models\Profile;
use App\Models\SeoMeta;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicSeo
{
    /**
     * Map public route names to their seo_metas page_key.
     *
     * @var array<string, string>
     */
    private const ROUTE_PAGE_KEYS = [
        'home' => 'home',
        'about' => 'about',
        'expertise.index' => 'expertise',
        'experience' => 'experience',
        'projects.index' => 'projects',
        'resume.index' => 'resume',
        'contact.show' => 'contact',
        'creative' => 'creative',
        'insights.index' => 'insights',
        'now' => 'now',
    ];

    /**
     * Resolve metadata, Open Graph, Twitter Card, robots directives, and JSON-LD graph for a public page.
     *
     * @param  array{
     *     title?: string,
     *     description?: string,
     *     pageKey?: ?string,
     *     canonical?: ?string,
     *     noindex?: bool,
     *     ogType?: string,
     *     ogImage?: ?string,
     *     ogImageAlt?: ?string,
     *     publishedTime?: ?string,
     *     modifiedTime?: ?string,
     *     schemas?: array<int, array<string, mixed>>,
     * }  $input
     * @return array<string, mixed>
     */
    public static function resolve(array $input): array
    {
        $routeName = Route::currentRouteName();
        $pageKey = $input['pageKey'] ?? ($routeName ? (self::ROUTE_PAGE_KEYS[$routeName] ?? null) : null);

        $meta = ($pageKey && array_key_exists($pageKey, SeoMeta::PAGE_KEYS))
            ? SeoMeta::query()->where('page_key', $pageKey)->first()
            : null;

        $systemSettings = SiteSetting::getValue('system_settings', []);

        $title = trim((string) ($meta?->title ?: ($input['title'] ?? ($systemSettings['site_name'] ?? config('app.name', 'SHOVON')))));
        $description = self::cleanDescription((string) ($meta?->description ?: ($input['description'] ?? '')));
        $canonical = self::absoluteUrl((string) ($meta?->canonical_url ?: ($input['canonical'] ?? url()->current())));

        $noindex = (bool) (
            ($input['noindex'] ?? false)
            || app()->environment('staging')
            || ($meta?->noindex ?? false)
            || ($systemSettings['force_noindex'] ?? false)
        );
        $robots = $noindex
            ? 'noindex, nofollow'
            : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

        $profile = Profile::query()
            ->with([
                'media',
                'socialLinks' => fn ($query) => $query->where('is_visible', true)->orderBy('sort_order')->orderBy('id'),
            ])
            ->first();

        $portraitUrl = $profile?->getFirstMedia('portrait')?->getUrl();
        $portraitAlt = $profile?->getFirstMedia('portrait')?->getCustomProperty('alt', $profile->full_name);

        $rawOgImage = ! $noindex ? ($input['ogImage'] ?? $portraitUrl) : null;
        $ogImage = $rawOgImage ? self::absoluteUrl((string) $rawOgImage) : null;
        $ogImageAlt = $ogImage ? trim((string) ($input['ogImageAlt'] ?? $portraitAlt ?? $title)) : null;

        $ogType = (string) ($input['ogType'] ?? match ($routeName) {
            'about' => 'profile',
            'insights.show' => 'article',
            default => 'website',
        });

        $jsonLd = null;
        if (! $noindex) {
            $jsonLd = self::buildJsonLd(
                routeName: $routeName,
                pageKey: $pageKey,
                title: $title,
                description: $description,
                canonical: $canonical,
                profile: $profile,
                portraitUrl: $portraitUrl ? self::absoluteUrl($portraitUrl) : null,
                extraSchemas: $input['schemas'] ?? [],
            );
        }

        $logoPath = isset($systemSettings['logo_path']) && is_string($systemSettings['logo_path']) && $systemSettings['logo_path'] !== ''
            ? $systemSettings['logo_path']
            : null;
        $logoDarkPath = isset($systemSettings['logo_dark_path']) && is_string($systemSettings['logo_dark_path']) && $systemSettings['logo_dark_path'] !== ''
            ? $systemSettings['logo_dark_path']
            : null;

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'noindex' => $noindex,
            'robots' => $robots,
            'author' => $profile?->full_name,
            'siteName' => trim((string) ($systemSettings['site_name'] ?? '')) ?: config('app.name', 'SHOVON'),
            'siteLogo' => $logoPath && Storage::disk('public')->exists($logoPath) ? Storage::disk('public')->url($logoPath) : null,
            'siteLogoDark' => $logoDarkPath && Storage::disk('public')->exists($logoDarkPath) ? Storage::disk('public')->url($logoDarkPath) : null,
            'footerTagline' => trim((string) ($systemSettings['footer_tagline'] ?? '')) ?: 'Johirul Islam Shovon — Full-Stack Digital Professional, Dhaka, Bangladesh.',
            'ogType' => $ogType,
            'ogImage' => $ogImage,
            'ogImageAlt' => $ogImageAlt,
            'twitterCard' => $ogImage ? 'summary_large_image' : 'summary',
            'publishedTime' => $input['publishedTime'] ?? null,
            'modifiedTime' => $input['modifiedTime'] ?? null,
            'jsonLd' => $jsonLd,
        ];
    }

    /**
     * Build a BreadcrumbList JSON-LD object.
     *
     * @param  array<int, array{name: string, url?: string|null}>  $items
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];

            if (! empty($item['url'])) {
                $entry['item'] = self::absoluteUrl($item['url']);
            }

            $list[] = $entry;
        }

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $extraSchemas
     */
    private static function buildJsonLd(
        ?string $routeName,
        ?string $pageKey,
        string $title,
        string $description,
        string $canonical,
        ?Profile $profile,
        ?string $portraitUrl,
        array $extraSchemas,
    ): string {
        $siteId = self::absoluteUrl(route('home')).'#website';
        $personId = self::absoluteUrl(route('home')).'#person';

        $graph = [
            [
                '@type' => 'WebSite',
                '@id' => $siteId,
                'url' => self::absoluteUrl(route('home')),
                'name' => $profile ? $profile->full_name : config('app.name', 'SHOVON'),
                'description' => $profile?->short_bio ?: $description,
            ],
        ];

        if ($profile) {
            $person = [
                '@type' => 'Person',
                '@id' => $personId,
                'name' => $profile->full_name,
                'url' => self::absoluteUrl(route('home')),
            ];

            if (! empty($profile->headline)) {
                $person['jobTitle'] = $profile->headline;
            }
            if (! empty($profile->short_bio)) {
                $person['description'] = self::cleanDescription($profile->short_bio);
            }
            if ($portraitUrl) {
                $person['image'] = $portraitUrl;
            }
            if (! empty($profile->city) || ! empty($profile->country)) {
                $person['address'] = array_filter([
                    '@type' => 'PostalAddress',
                    'addressLocality' => $profile->city ?: null,
                    'addressCountry' => $profile->country ?: null,
                ]);
            }

            $sameAs = $profile->socialLinks
                ->filter(fn ($link) => (bool) $link->is_visible && ! empty($link->url))
                ->pluck('url')
                ->values()
                ->all();

            if (! empty($sameAs)) {
                $person['sameAs'] = $sameAs;
            }

            if (in_array($pageKey, ['home', 'about', 'expertise'], true)) {
                $skills = Skill::query()
                    ->published()
                    ->whereHas('category', fn ($q) => $q->where('visibility', Visibility::Public->value))
                    ->with('evidences.evidenceable')
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order')
                    ->get()
                    ->filter(fn (Skill $skill) => ! $skill->is_featured || $skill->hasPublicEvidence())
                    ->take(24)
                    ->pluck('name')
                    ->values()
                    ->all();

                if (! empty($skills)) {
                    $person['knowsAbout'] = $skills;
                }
            }

            $graph[] = $person;
        }

        $webPageType = match ($routeName) {
            'about' => 'ProfilePage',
            'contact.show' => 'ContactPage',
            'projects.index', 'expertise.index', 'insights.index', 'creative', 'resume.index' => 'CollectionPage',
            default => 'WebPage',
        };

        $webPage = [
            '@type' => $webPageType,
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => $title,
            'description' => $description,
            'isPartOf' => ['@id' => $siteId],
        ];

        if ($profile) {
            $webPage['about'] = ['@id' => $personId];
            if ($webPageType === 'ProfilePage') {
                $webPage['mainEntity'] = ['@id' => $personId];
            }
        }

        $graph[] = $webPage;

        $hasBreadcrumbs = collect($extraSchemas)->contains(fn ($s) => ($s['@type'] ?? null) === 'BreadcrumbList');
        if (! $hasBreadcrumbs) {
            $defaultBreadcrumbLabel = match ($routeName) {
                'about' => 'About',
                'expertise.index' => 'Expertise',
                'experience' => 'Experience',
                'projects.index' => 'Projects',
                'resume.index' => 'Resume',
                'contact.show' => 'Contact',
                'creative' => 'Creative Works',
                'now' => 'Now',
                'insights.index' => 'Insights',
                default => null,
            };

            if ($defaultBreadcrumbLabel !== null) {
                $graph[] = self::breadcrumbs([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => $defaultBreadcrumbLabel, 'url' => $canonical],
                ]);
            }
        }

        foreach ($extraSchemas as $schema) {
            if (! is_array($schema) || empty($schema)) {
                continue;
            }

            if ($profile && ! isset($schema['author']) && in_array($schema['@type'] ?? '', ['Article', 'CreativeWork'], true)) {
                $schema['author'] = ['@id' => $personId];
            }

            $graph[] = $schema;
        }

        return (string) json_encode([
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }

    private static function cleanDescription(string $text): string
    {
        $normalized = trim((string) preg_replace('/\s+/', ' ', strip_tags($text)));

        return Str::limit($normalized, 320, '...');
    }

    private static function absoluteUrl(string $pathOrUrl): string
    {
        if (Str::startsWith($pathOrUrl, ['http://', 'https://'])) {
            return $pathOrUrl;
        }

        return url($pathOrUrl);
    }
}
