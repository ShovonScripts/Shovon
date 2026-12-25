<?php

namespace App\Sections;

use App\Enums\Visibility;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\Tool;
use App\Sections\Contracts\SectionType;
use Carbon\Carbon;

class OverviewSection implements SectionType
{
    public function key(): string
    {
        return 'overview';
    }

    public function label(): string
    {
        return 'Overview';
    }

    public function description(): string
    {
        return 'Computed snapshot from published records: experience duration, competencies, stack, industries, and responsibilities.';
    }

    public function defaultConfig(): array
    {
        return [
            'eyebrow' => 'Overview',
            'title' => 'Profile at a glance',
            'show_responsibilities' => true,
        ];
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:120'],
            'show_responsibilities' => ['sometimes', 'boolean'],
        ];
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow label', 'type' => 'text', 'placeholder' => 'Overview'],
            ['name' => 'title', 'label' => 'Heading', 'type' => 'text', 'placeholder' => 'Profile at a glance'],
            ['name' => 'show_responsibilities', 'label' => 'Show key responsibilities', 'type' => 'boolean'],
        ];
    }

    public function data(array $config, ?Profile $profile): array
    {
        $experiences = Experience::query()
            ->published()
            ->with('responsibilities')
            ->orderByDesc('started_on')
            ->get();

        $earliestStart = $experiences->pluck('started_on')->filter()->sort()->first();
        $experienceDuration = null;
        if ($earliestStart instanceof Carbon) {
            $months = (int) floor($earliestStart->diffInMonths(now()));
            if ($months >= 12) {
                $years = (int) floor($months / 12);
                $experienceDuration = "{$years}+ years";
            } elseif ($months >= 1) {
                $experienceDuration = $months === 1 ? '1 month' : "{$months} months";
            } else {
                $experienceDuration = 'Under 1 month';
            }
        }

        $publicCategoriesCount = SkillCategory::query()
            ->where('visibility', Visibility::Public->value)
            ->whereHas('skills', fn ($q) => $q->published())
            ->count();

        $publishedSkillsCount = Skill::query()
            ->published()
            ->whereHas('category', fn ($q) => $q->where('visibility', Visibility::Public->value))
            ->count();

        $publishedProjectsCount = Project::query()->published()->count();

        $tools = Tool::query()
            ->where(function ($q): void {
                $q->whereHas('projects', fn ($pq) => $pq->published())
                    ->orWhereHas('skills', fn ($sq) => $sq->published());
            })
            ->orderBy('name')
            ->limit(18)
            ->pluck('name')
            ->values()
            ->all();

        $industries = $experiences
            ->pluck('industry')
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->unique()
            ->values()
            ->all();

        $responsibilities = [];
        if ($config['show_responsibilities'] ?? true) {
            $responsibilities = $experiences
                ->flatMap(fn (Experience $exp) => $exp->responsibilities
                    ->where('type', 'responsibility')
                    ->pluck('body'))
                ->filter()
                ->unique()
                ->take(5)
                ->values()
                ->all();
        }

        $hasData = $experiences->isNotEmpty()
            || $publishedSkillsCount > 0
            || $publishedProjectsCount > 0
            || ! empty($tools);

        return [
            'has_data' => $hasData,
            'eyebrow' => $config['eyebrow'] ?? 'Overview',
            'title' => $config['title'] ?? 'Profile at a glance',
            'experience_duration' => $experienceDuration,
            'roles_count' => $experiences->count(),
            'competency_categories_count' => $publicCategoriesCount,
            'published_skills_count' => $publishedSkillsCount,
            'published_projects_count' => $publishedProjectsCount,
            'tools' => $tools,
            'industries' => $industries,
            'responsibilities' => $responsibilities,
        ];
    }
}
