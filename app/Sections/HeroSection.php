<?php

namespace App\Sections;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Sections\Contracts\SectionType;
use App\ViewModels\ProfileViewModel;

class HeroSection implements SectionType
{
    public function key(): string
    {
        return 'hero';
    }

    public function label(): string
    {
        return 'Hero';
    }

    public function description(): string
    {
        return 'Name, headline identity, sub-line, portrait, social links, and primary actions.';
    }

    public function defaultConfig(): array
    {
        return [
            'show_social_links' => true,
        ];
    }

    public function rules(): array
    {
        return [
            'show_social_links' => ['sometimes', 'boolean'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'show_social_links', 'label' => 'Show social links', 'type' => 'boolean'],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        return [
            'profile' => ProfileViewModel::fromModel($profile),
            'has_experience' => Experience::query()->published()->exists(),
            'has_projects' => Project::query()->published()->exists(),
            'show_social_links' => (bool) ($config['show_social_links'] ?? true),
        ];
    }
}
