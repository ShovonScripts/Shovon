<?php

namespace App\Actions\Identity;

use App\Models\Profile;
use App\Models\SocialLink;

class SaveSocialLink
{
    /**
     * Create or update a social link belonging to the given profile.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(Profile $profile, array $data, ?SocialLink $socialLink = null): SocialLink
    {
        $attributes = [
            'profile_id' => $profile->id,
            'platform' => trim((string) $data['platform']),
            'url' => trim((string) $data['url']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_visible' => (bool) ($data['is_visible'] ?? true),
        ];

        if ($socialLink) {
            $socialLink->update($attributes);

            return $socialLink->fresh();
        }

        return SocialLink::query()->create($attributes);
    }
}
