<?php

namespace App\ViewModels;

use App\Models\Experience;
use App\Support\MediaHelper;

class ExperienceViewModel
{
    /**
     * Shape an Experience model into an explicit public array.
     *
     * @return array<string, mixed>
     */
    public static function fromModel(Experience $experience): array
    {
        $start = $experience->started_on?->format('M Y') ?? '';
        $end = $experience->ended_on ? $experience->ended_on->format('M Y') : 'Present';
        $period = trim("{$start} — {$end}", ' —');

        $responsibilities = [];
        $outcomes = [];

        if ($experience->relationLoaded('responsibilities')) {
            foreach ($experience->responsibilities as $item) {
                if ($item->type === 'outcome') {
                    $outcomes[] = $item->body;
                } else {
                    $responsibilities[] = $item->body;
                }
            }
        }

        $projects = $experience->relationLoaded('projects')
            ? $experience->projects
                ->filter(fn ($project) => method_exists($project, 'isPubliclyVisible') && $project->isPubliclyVisible())
                ->map(fn ($project) => [
                    'title' => $project->title,
                    'outcome_line' => $project->outcome_line,
                    'url' => route('projects.show', ['slug' => $project->slug]),
                ])
                ->values()
                ->all()
            : [];

        $logo = $experience->relationLoaded('media')
            ? $experience->getFirstMedia('logo')
            : null;

        return [
            'id' => $experience->id,
            'organization' => $experience->organization,
            'title' => $experience->title,
            'employment_type' => $experience->employment_type,
            'industry' => $experience->industry,
            'location' => $experience->location,
            'period' => $period !== '' ? $period : '—',
            'is_current' => $experience->ended_on === null,
            'summary' => $experience->summary,
            'logo' => $logo ? MediaHelper::imagePayload($logo, $experience->organization.' logo') : null,
            'responsibilities' => $responsibilities,
            'outcomes' => $outcomes,
            'bullets' => [...$responsibilities, ...$outcomes],
            'projects' => $projects,
        ];
    }
}
