<?php

namespace App\Sections;

use App\Models\Achievement;
use App\Models\Profile;
use App\Sections\Contracts\SectionType;

class AchievementsSection implements SectionType
{
    public function key(): string
    {
        return 'achievements';
    }

    public function label(): string
    {
        return 'Achievements';
    }

    public function description(): string
    {
        return 'Published achievements and recognition. Hidden automatically when empty.';
    }

    public function defaultConfig(): array
    {
        return [
            'eyebrow' => 'Recognition',
            'title' => 'Achievements',
            'limit' => 4,
        ];
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:120'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:12'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow label', 'type' => 'text', 'placeholder' => 'Recognition'],
            ['name' => 'title', 'label' => 'Heading', 'type' => 'text', 'placeholder' => 'Achievements'],
            ['name' => 'limit', 'label' => 'Maximum achievements', 'type' => 'number', 'min' => 1, 'max' => 12],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        $limit = max(1, min(12, (int) ($config['limit'] ?? 4)));

        $achievements = Achievement::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('achieved_on')
            ->limit($limit)
            ->get()
            ->map(fn (Achievement $ach) => [
                'title' => $ach->title,
                'awarded_by' => $ach->awarded_by,
                'achieved_on' => $ach->achieved_on?->format('M Y'),
                'description' => $ach->description,
            ])
            ->all();

        return [
            'eyebrow' => $config['eyebrow'] ?? 'Recognition',
            'title' => $config['title'] ?? 'Achievements',
            'achievements' => $achievements,
        ];
    }
}
