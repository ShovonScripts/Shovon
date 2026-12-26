<?php

namespace App\ViewModels;

use App\Enums\Visibility;
use App\Models\Article;
use App\Models\CreativeWork;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ResumeVariant;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Support\Facades\Route;

class PublicNavigation
{
    /**
     * Build public primary navigation items in the order defined in docs/04-information-architecture.md.
     * An item appears only when its page has published content.
     *
     * @return array<int, array{label: string, href: string, active: bool}>
     */
    public static function items(): array
    {
        $items = [];

        if (Route::has('about') && Profile::query()->exists()) {
            $items[] = [
                'label' => 'About',
                'href' => route('about'),
                'active' => request()->routeIs('about'),
            ];
        }

        if (Route::has('expertise.index') && Skill::query()->published()->exists()) {
            $items[] = [
                'label' => 'Expertise',
                'href' => route('expertise.index'),
                'active' => request()->routeIs('expertise.*'),
            ];
        }

        if (Route::has('experience') && Experience::query()->published()->exists()) {
            $items[] = [
                'label' => 'Experience',
                'href' => route('experience'),
                'active' => request()->routeIs('experience'),
            ];
        }

        if (Route::has('projects.index') && Project::query()->published()->exists()) {
            $items[] = [
                'label' => 'Projects',
                'href' => route('projects.index'),
                'active' => request()->routeIs('projects.*'),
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
            ];
        }

        if (Route::has('contact.show') && Profile::query()->whereNotNull('public_email')->exists()) {
            $items[] = [
                'label' => 'Contact',
                'href' => route('contact.show'),
                'active' => request()->routeIs('contact.*'),
            ];
        }

        if (Route::has('creative') && CreativeWork::query()->published()->exists()) {
            $items[] = [
                'label' => 'Creative',
                'href' => route('creative'),
                'active' => request()->routeIs('creative'),
            ];
        }

        if (Route::has('insights.index') && Article::query()->published()->exists()) {
            $items[] = [
                'label' => 'Insights',
                'href' => route('insights.index'),
                'active' => request()->routeIs('insights.*'),
            ];
        }

        $now = SiteSetting::getValue('now_page');
        if (Route::has('now') && ! empty($now['is_published'])) {
            $items[] = [
                'label' => 'Now',
                'href' => route('now'),
                'active' => request()->routeIs('now'),
            ];
        }

        return $items;
    }
}
