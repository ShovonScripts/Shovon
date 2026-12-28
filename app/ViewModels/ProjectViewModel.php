<?php

namespace App\ViewModels;

use App\Enums\Visibility;
use App\Models\Project;
use App\Support\MediaHelper;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ProjectViewModel
{
    /**
     * @return array<string, mixed>
     */
    public static function card(Project $project): array
    {
        $firstMedia = $project->relationLoaded('media')
            ? $project->getMedia('gallery')->first()
            : null;

        return [
            'title' => $project->title,
            'slug' => $project->slug,
            'url' => route('projects.show', ['slug' => $project->slug]),
            'category_name' => $project->relationLoaded('category') ? $project->category?->name : null,
            'category_slug' => $project->relationLoaded('category') ? $project->category?->slug : null,
            'period' => self::formatPeriod($project),
            'outcome_line' => $project->outcome_line,
            'state' => ucfirst($project->state),
            'is_featured' => $project->is_featured,
            'thumbnail' => $firstMedia ? MediaHelper::imagePayload($firstMedia, $project->title) : null,
            'tools' => $project->relationLoaded('tools')
                ? $project->tools->pluck('name')->values()->all()
                : [],
        ];
    }

    /**
     * @param  array<int, array{name: string, slug: string, url: string}>  $relatedSkills
     * @return array<string, mixed>
     */
    public static function detail(Project $project, array $relatedSkills): array
    {
        $gallery = $project->relationLoaded('media')
            ? $project->getMedia('gallery')->map(fn (Media $m) => MediaHelper::imagePayload($m, $project->title))->values()->all()
            : [];

        return [
            ...self::card($project),
            'role' => $project->role,
            'live_url' => $project->live_url,
            'repo_url' => $project->repo_url,
            'problem' => $project->problem,
            'constraints' => $project->constraints,
            'approach' => $project->approach,
            'contribution' => $project->contribution,
            'result' => $project->result,
            'retrospective' => $project->retrospective,
            'gallery' => $gallery,
            'related_skills' => $relatedSkills,
            'published_at_iso' => $project->published_at?->toAtomString(),
            'updated_at_iso' => $project->updated_at?->toAtomString(),
            'noindex' => $project->visibility === Visibility::Unlisted,
        ];
    }

    private static function formatPeriod(Project $project): ?string
    {
        $start = $project->started_on?->format('M Y') ?? '';
        $end = $project->ended_on?->format('M Y') ?? ($start !== '' ? ucfirst($project->state) : '');
        $period = trim("{$start} — {$end}", ' —');

        return $period !== '' ? $period : null;
    }
}
