<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Sample Owner';

        return [
            'user_id' => User::factory(),
            'full_name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'headline' => 'Sample Headline',
            'subheadline' => null,
            'short_bio' => null,
            'long_bio' => null,
            'city' => 'Dhaka',
            'country' => 'Bangladesh',
            'public_email' => null,
            'phone' => null,
            'availability' => null,
        ];
    }
}
