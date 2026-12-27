<?php

namespace App\ViewModels;

use App\Enums\Visibility;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\Certification;
use App\Models\CreativeWork;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillEvidence;

class SkillViewModel
{
    /**
     * @return array<string, mixed>
     */
    public static function summary(Skill $skill): array
    {
        $publicEvidenceCount = $skill->relationLoaded('evidences')
            ? $skill->evidences->filter(fn (SkillEvidence $ev) => $ev->isPubliclyVisible())->count()
            : 0;

        return [
            'name' => $skill->name,
            'slug' => $skill->slug,
            'url' => route('expertise.show', ['slug' => $skill->slug]),
            'category_name' => $skill->relationLoaded('category') ? $skill->category?->name : null,
            'category_slug' => $skill->relationLoaded('category') ? $skill->category?->slug : null,
            'level' => $skill->level?->value,
            'level_label' => $skill->level?->label(),
            'level_definition' => $skill->level?->definition(),
            'duration' => $skill->durationLabel(),
            'is_featured' => $skill->is_featured,
            'description' => $skill->description,
            'tools' => $skill->relationLoaded('tools')
                ? $skill->tools->pluck('name')->values()->all()
                : [],
            'public_evidence_count' => $publicEvidenceCount,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function detail(Skill $skill): array
    {
        $evidenceGroups = [];

        if ($skill->relationLoaded('evidences')) {
            $publicItems = $skill->evidences
                ->filter(fn (SkillEvidence $ev) => $ev->isPubliclyVisible())
                ->map(function (SkillEvidence $ev): array {
                    $target = $ev->evidenceable;
                    $href = match (true) {
                        $target instanceof Project => route('projects.show', ['slug' => $target->slug]),
                        $target instanceof CreativeWork => route('creative'),
                        $target instanceof Article => route('insights.show', ['slug' => $target->slug]),
                        $target instanceof Experience => route('experience'),
                        $target instanceof Certification, $target instanceof Achievement => route('about'),
                        default => null,
                    };

                    return [
                        'type_label' => $ev->targetTypeLabel(),
                        'title' => $ev->targetTitle(),
                        'note' => $ev->note,
                        'href' => $href,
                    ];
                });

            foreach ($publicItems->groupBy('type_label') as $groupLabel => $groupItems) {
                $evidenceGroups[] = [
                    'label' => $groupLabel,
                    'items' => $groupItems->values()->all(),
                ];
            }
        }

        return [
            ...self::summary($skill),
            'noindex' => $skill->visibility === Visibility::Unlisted,
            'evidence_groups' => $evidenceGroups,
        ];
    }
}
