<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SocialLink>
 */
class SocialLinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profile_id' => Profile::factory(),
            'platform' => 'GitHub',
            'url' => 'https://example.com/sample-profile',
            'sort_order' => 0,
            'is_visible' => true,
        ];
    }
}
