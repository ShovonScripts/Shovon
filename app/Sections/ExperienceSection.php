<?php

namespace App\Sections;

use App\Models\Experience;
use App\Models\Profile;
use App\Sections\Contracts\SectionType;
use App\ViewModels\ExperienceViewModel;

class ExperienceSection implements SectionType
{
    public function key(): string
    {
        return 'experience';
    }

    public function label(): string
    {
        return 'Experience';
    }

    public function description(): string
    {
        return 'Latest published roles with a link to the full timeline.';
    }

    public function defaultConfig(): array
    {
        return [
            'eyebrow' => 'Career',
            'title' => 'Selected experience',
            'limit' => 3,
        ];
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:120'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:10'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow label', 'type' => 'text', 'placeholder' => 'Career'],
            ['name' => 'title', 'label' => 'Heading', 'type' => 'text', 'placeholder' => 'Selected experience'],
            ['name' => 'limit', 'label' => 'Maximum roles', 'type' => 'number', 'min' => 1, 'max' => 10],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        $limit = max(1, min(10, (int) ($config['limit'] ?? 3)));

        $experiencesQuery = Experience::query()->published();
        $hasMore = (clone $experiencesQuery)->count() > $limit;

        $experiences = $experiencesQuery
            ->with([
                'media',
                'responsibilities',
                'projects' => fn ($q) => $q->published()->orderBy('sort_order')->orderByDesc('started_on'),
            ])
            ->orderBy('sort_order')
            ->orderByDesc('started_on')
            ->limit($limit)
            ->get()
            ->map(fn (Experience $experience) => ExperienceViewModel::fromModel($experience))
            ->all();

        return [
            'eyebrow' => $config['eyebrow'] ?? 'Career',
            'title' => $config['title'] ?? 'Selected experience',
            'experiences' => $experiences,
            'has_more' => $hasMore,
        ];
    }
}
