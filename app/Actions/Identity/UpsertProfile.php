<?php

namespace App\Actions\Identity;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class UpsertProfile
{
    /**
     * Create or update the owner's profile record and optional portrait photo.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(User $user, array $data, ?UploadedFile $portrait = null, bool $removePortrait = false): Profile
    {
        $slug = filled($data['slug'] ?? null)
            ? Str::slug((string) $data['slug'])
            : Str::slug((string) $data['full_name']);

        $profile = Profile::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'full_name' => trim((string) $data['full_name']),
                'slug' => $slug,
                'headline' => trim((string) $data['headline']),
                'subheadline' => $data['subheadline'] ?? null,
                'short_bio' => $data['short_bio'] ?? null,
                'long_bio' => $data['long_bio'] ?? null,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
                'public_email' => $data['public_email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'availability' => $data['availability'] ?? null,
            ]
        );

        if ($removePortrait) {
            $profile->clearMediaCollection('portrait');
        }

        if ($portrait) {
            $extension = strtolower($portrait->getClientOriginalExtension() ?: $portrait->extension() ?: 'jpg');
            $profile->addMedia($portrait)
                ->usingFileName(Str::random(32).'.'.$extension)
                ->withCustomProperties(['alt' => (string) ($data['portrait_alt'] ?? $profile->full_name)])
                ->toMediaCollection('portrait');
        }

        return $profile->fresh();
    }
}
