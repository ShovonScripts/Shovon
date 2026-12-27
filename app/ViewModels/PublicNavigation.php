<?php

namespace App\ViewModels;

use App\Enums\Visibility;
use App\Models\Article;
use App\Models\CreativeWork;
use App\Models\Experience;
use App\Models\NavigationItem;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ResumeVariant;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class PublicNavigation
{
    /**
     * Build public primary navigation items in the order defined in docs/04-information-architecture.md,
     * followed by any enabled custom header items configured in Control Center.
     *
     * @return array<int, array{label: string, href: string, active: bool, external?: bool}>
     */
    public static function items(): array
    {
        $items = [];

        if (Route::has('about') && Profile::query()->exists()) {
            $items[] = [
                'label' => 'About',
                'href' => route('about'),
                'active' => request()->routeIs('about'),
                'external' => false,
            ];
        }

        if (Route::has('expertise.index') && Skill::query()->published()->exists()) {
            $items[] = [
                'label' => 'Expertise',
                'href' => route('expertise.index'),
                'active' => request()->routeIs('expertise.*'),
                'external' => false,
            ];
        }

        if (Route::has('experience') && Experience::query()->published()->exists()) {
            $items[] = [
                'label' => 'Experience',
                'href' => route('experience'),
                'active' => request()->routeIs('experience'),
                'external' => false,
            ];
        }

        if (Route::has('projects.index') && Project::query()->published()->exists()) {
            $items[] = [
                'label' => 'Projects',
                'href' => route('projects.index'),
                'active' => request()->routeIs('projects.*'),
                'external' => false,
            ];
        }

        if (
            Route::has('resume.index')
            && ResumeVariant::query()
                ->where('visibility', Visibility::Public->value)
                ->whereHas('versions', fn ($q) => $q->where('is_public', true)->where('pdf_status', 'ready'))
                ->exists()
        ) {
            $items[] = [
                'label' => 'Resume',
                'href' => route('resume.index'),
                'active' => request()->routeIs('resume.*'),
                'external' => false,
            ];
        }

        if (Route::has('contact.show') && Profile::query()->whereNotNull('public_email')->exists()) {
            $items[] = [
                'label' => 'Contact',
                'href' => route('contact.show'),
                'active' => request()->routeIs('contact.*'),
                'external' => false,
            ];
        }

        if (Route::has('creative') && CreativeWork::query()->published()->exists()) {
            $items[] = [
                'label' => 'Creative',
                'href' => route('creative'),
                'active' => request()->routeIs('creative'),
                'external' => false,
            ];
        }

        if (Route::has('insights.index') && Article::query()->published()->exists()) {
            $items[] = [
                'label' => 'Insights',
                'href' => route('insights.index'),
                'active' => request()->routeIs('insights.*'),
                'external' => false,
            ];
        }

        $now = SiteSetting::getValue('now_page');
        if (Route::has('now') && ! empty($now['is_published'])) {
            $items[] = [
                'label' => 'Now',
                'href' => route('now'),
                'active' => request()->routeIs('now'),
                'external' => false,
            ];
        }

        return self::appendCustomItems($items, 'header');
    }

    /**
     * Return custom footer navigation items when configured, or fall back to primary navigation.
     *
     * @return array<int, array{label: string, href: string, active: bool, external?: bool}>
     */
    public static function footerItems(): array
    {
        $custom = self::customItems('footer');

        return $custom !== [] ? $custom : self::items();
    }

    /**
     * @param  array<int, array{label: string, href: string, active: bool, external?: bool}>  $items
     * @return array<int, array{label: string, href: string, active: bool, external?: bool}>
     */
    private static function appendCustomItems(array $items, string $location): array
    {
        $existingPaths = collect($items)
            ->map(fn (array $item) => self::normalizeComparableUrl($item['href']))
            ->all();

        foreach (self::customItems($location) as $custom) {
            if (in_array(self::normalizeComparableUrl($custom['href']), $existingPaths, true)) {
                continue;
            }
            $items[] = $custom;
        }

        return $items;
    }

    /**
     * @return array<int, array{label: string, href: string, active: bool, external: bool}>
     */
    private static function customItems(string $location): array
    {
        return NavigationItem::query()
            ->where('location', $location)
            ->where('is_enabled', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (NavigationItem $item): ?array {
                $raw = trim((string) ($item->url ?? ''));
                if ($raw === '' && $item->route_name && Route::has($item->route_name)) {
                    $raw = route($item->route_name);
                }
                if ($raw === '') {
                    return null;
                }

                $isExternal = Str::startsWith($raw, ['http://', 'https://'])
                    && ! Str::startsWith($raw, [url('/'), config('app.url')]);
                $href = $isExternal ? $raw : (Str::startsWith($raw, ['/', 'http://', 'https://']) ? $raw : '/'.ltrim($raw, '/'));

                $currentPath = '/'.ltrim(request()->path(), '/');
                $targetPath = self::normalizeComparableUrl($href);
                $active = ! $isExternal && $targetPath !== '' && ($currentPath === $targetPath || ($targetPath !== '/' && Str::startsWith($currentPath, $targetPath.'/')));

                return [
                    'label' => $item->label,
                    'href' => $href,
                    'active' => $active,
                    'external' => $isExternal,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private static function normalizeComparableUrl(string $href): string
    {
        $path = parse_url($href, PHP_URL_PATH);

        return '/'.trim((string) ($path ?? $href), '/');
    }
}
