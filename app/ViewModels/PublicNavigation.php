<?php

namespace App\ViewModels;

use App\Models\Experience;
use App\Models\Profile;
use Illuminate\Support\Facades\Route;

class PublicNavigation
{
    /**
     * Build public primary navigation items.
     * Per docs/04-information-architecture.md: an item appears only when its page has published content.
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

        if (Route::has('experience') && Experience::query()->published()->exists()) {
            $items[] = [
                'label' => 'Experience',
                'href' => route('experience'),
                'active' => request()->routeIs('experience'),
            ];
        }

        return $items;
    }
}
