<?php

namespace App\ViewModels;

use App\Models\Profile;
use App\Support\MediaHelper;

class ProfileViewModel
{
    /**
     * Shape a Profile model into an explicit public array (never expose raw models to views).
     *
     * @return array<string, mixed>|null
     */
    public static function fromModel(?Profile $profile): ?array
    {
        if (! $profile) {
            return null;
        }

        $portrait = $profile->relationLoaded('media')
            ? $profile->getFirstMedia('portrait')
            : null;
        $portraitImage = $portrait ? MediaHelper::imagePayload($portrait, $profile->full_name, 320, 320) : null;

        $socialLinks = $profile->relationLoaded('socialLinks')
            ? $profile->socialLinks
                ->filter(fn ($link) => (bool) $link->is_visible)
                ->map(fn ($link) => [
                    'platform' => $link->platform,
                    'url' => $link->url,
                ])
                ->values()
                ->all()
            : [];

        $locationParts = array_filter([
            $profile->city,
            $profile->country,
        ]);

        return [
            'full_name' => $profile->full_name,
            'headline' => $profile->headline,
            'subheadline' => $profile->subheadline,
            'short_bio' => $profile->short_bio,
            'long_bio' => $profile->long_bio,
            'city' => $profile->city,
            'country' => $profile->country,
            'location' => implode(', ', $locationParts) ?: null,
            'public_email' => $profile->public_email,
            'phone' => $profile->phone,
            'availability' => $profile->availability,
            'portrait_url' => $portraitImage['url'] ?? null,
            'portrait_webp_url' => $portraitImage['webp_url'] ?? null,
            'portrait_alt' => $portraitImage['alt'] ?? null,
            'social_links' => $socialLinks,
        ];
    }
}
