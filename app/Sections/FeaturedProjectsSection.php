<?php

namespace App\Sections;

use App\Models\Profile;
use App\Models\Project;
use App\Sections\Contracts\SectionType;
use App\ViewModels\ProjectViewModel;

class FeaturedProjectsSection implements SectionType
{
    public function key(): string
    {
        return 'featured_projects';
    }

    public function label(): string
    {
        return 'Selected projects';
    }

    public function description(): string
    {
        return 'Featured published projects cleared by publishing permission.';
    }

    public function defaultConfig(): array
    {
        return [
            'eyebrow' => 'Work',
            'title' => 'Selected projects',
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
            ['name' => 'eyebrow', 'label' => 'Eyebrow label', 'type' => 'text', 'placeholder' => 'Work'],
            ['name' => 'title', 'label' => 'Heading', 'type' => 'text', 'placeholder' => 'Selected projects'],
            ['name' => 'limit', 'label' => 'Maximum projects', 'type' => 'number', 'min' => 1, 'max' => 12],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        $limit = max(1, min(12, (int) ($config['limit'] ?? 4)));

        $baseQuery = Project::query()->published();
        $totalCount = (clone $baseQuery)->count();

        $projects = $baseQuery
            ->with(['category', 'tools', 'media'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('started_on')
            ->limit($limit)
            ->get()
            ->map(fn (Project $project) => ProjectViewModel::card($project))
            ->all();

        return [
            'eyebrow' => $config['eyebrow'] ?? 'Work',
            'title' => $config['title'] ?? 'Selected projects',
            'projects' => $projects,
            'has_more' => $totalCount > count($projects),
        ];
    }
}
