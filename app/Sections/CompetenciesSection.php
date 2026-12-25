<?php

namespace App\Sections;

use App\Enums\Visibility;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Sections\Contracts\SectionType;
use App\ViewModels\SkillViewModel;

class CompetenciesSection implements SectionType
{
    public function key(): string
    {
        return 'competencies';
    }

    public function label(): string
    {
        return 'Competencies';
    }

    public function description(): string
    {
        return 'Public skill categories with lead pillar first and featured skills backed by public evidence.';
    }

    public function defaultConfig(): array
    {
        return [
            'eyebrow' => 'Capabilities',
            'title' => 'Competency pillars',
            'skills_per_category' => 6,
        ];
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:120'],
            'skills_per_category' => ['sometimes', 'integer', 'min:1', 'max:20'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow label', 'type' => 'text', 'placeholder' => 'Capabilities'],
            ['name' => 'title', 'label' => 'Heading', 'type' => 'text', 'placeholder' => 'Competency pillars'],
            ['name' => 'skills_per_category', 'label' => 'Skills per pillar', 'type' => 'number', 'min' => 1, 'max' => 20],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        $limit = max(1, min(20, (int) ($config['skills_per_category'] ?? 6)));

        $categories = SkillCategory::query()
            ->where('visibility', Visibility::Public->value)
            ->orderByDesc('is_lead')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->with([
                'skills' => fn ($query) => $query
                    ->published()
                    ->with(['category', 'tools', 'evidences.evidenceable'])
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order')
                    ->orderBy('name'),
            ])
            ->get()
            ->map(function (SkillCategory $category) use ($limit): ?array {
                $skills = $category->skills
                    ->map(fn (Skill $skill) => SkillViewModel::summary($skill))
                    // Per docs/09: a featured skill with no public evidence is not shown on the homepage.
                    ->filter(fn (array $skill) => ! $skill['is_featured'] || $skill['public_evidence_count'] > 0)
                    ->take($limit)
                    ->values()
                    ->all();

                if (empty($skills)) {
                    return null;
                }

                return [
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'is_lead' => $category->is_lead,
                    'skills' => $skills,
                ];
            })
            ->filter()
            ->values()
            ->all();

        return [
            'eyebrow' => $config['eyebrow'] ?? 'Capabilities',
            'title' => $config['title'] ?? 'Competency pillars',
            'categories' => $categories,
        ];
    }
}
