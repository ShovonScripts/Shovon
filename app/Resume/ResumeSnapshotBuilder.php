<?php

namespace App\Resume;

use App\Models\Achievement;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\ResumeItem;
use App\Models\ResumeVariant;
use App\Models\Skill;

class ResumeSnapshotBuilder
{
    /**
     * Resolve a live, JSON-serializable snapshot of a resume variant from the master profile.
     *
     * @return array<string, mixed>
     */
    public function build(ResumeVariant $variant): array
    {
        $variant->loadMissing([
            'profile.socialLinks' => fn ($q) => $q->where('is_visible', true)->orderBy('sort_order')->orderBy('id'),
            'items.itemable',
        ]);

        $profile = $variant->profile;

        // Preload nested relations only for items present in this variant
        $experiences = $variant->items
            ->filter(fn (ResumeItem $i) => $i->itemable instanceof Experience)
            ->map->itemable;
        if ($experiences->isNotEmpty()) {
            $experiences->each(fn (Experience $e) => $e->loadMissing('responsibilities'));
        }

        $skills = $variant->items
            ->filter(fn (ResumeItem $i) => $i->itemable instanceof Skill)
            ->map->itemable;
        if ($skills->isNotEmpty()) {
            $skills->each(fn (Skill $s) => $s->loadMissing(['category', 'tools']));
        }

        $projects = $variant->items
            ->filter(fn (ResumeItem $i) => $i->itemable instanceof Project)
            ->map->itemable;
        if ($projects->isNotEmpty()) {
            $projects->each(fn (Project $p) => $p->loadMissing('tools'));
        }

        $location = trim(implode(', ', array_filter([
            $profile?->city,
            $profile?->country,
        ])));

        $links = $profile?->socialLinks
            ->map(fn ($link) => [
                'platform' => $link->platform,
                'url' => $link->url,
            ])
            ->values()
            ->all() ?? [];

        $skillGroups = $this->buildSkillGroups($variant);
        $experienceItems = $this->buildExperiences($variant);
        $projectItems = $this->buildProjects($variant);
        $educationItems = $this->buildEducation($variant);
        $certificationItems = $this->buildCertifications($variant);
        $achievementItems = $this->buildAchievements($variant);

        return [
            'generated_at' => now()->toIso8601String(),
            'variant' => [
                'id' => $variant->id,
                'name' => $variant->name,
                'slug' => $variant->slug,
                'template' => $variant->template,
            ],
            'header' => [
                'full_name' => $profile?->full_name ?? '',
                'headline' => $variant->headline ?: ($profile?->headline ?? ''),
                'location' => $location !== '' ? $location : null,
                'email' => $profile?->public_email,
                'phone' => $profile?->phone,
                'links' => $links,
            ],
            'summary' => $variant->summary ?: ($profile?->short_bio ?: null),
            'skills' => $skillGroups,
            'experience' => $experienceItems,
            'projects' => $projectItems,
            'education' => $educationItems,
            'certifications' => $certificationItems,
            'achievements' => $achievementItems,
        ];
    }

    /**
     * @return array<int, array{category: string, items: array<int, string>}>
     */
    private function buildSkillGroups(ResumeVariant $variant): array
    {
        $items = $variant->items
            ->where('section', 'skills')
            ->sortBy(['sort_order', 'id']);

        $groups = [];

        foreach ($items as $resumeItem) {
            $skill = $resumeItem->itemable;
            if (! $skill instanceof Skill) {
                continue;
            }

            $category = $skill->category?->name ?? 'Core Skills';
            $label = $resumeItem->override_text ?: $skill->name;
            $toolList = $skill->tools->pluck('name')->all();

            if (! empty($toolList) && ! $resumeItem->override_text) {
                $label .= ' ('.implode(', ', $toolList).')';
            }

            $groups[$category][] = $label;
        }

        $result = [];
        foreach ($groups as $category => $names) {
            $result[] = [
                'category' => $category,
                'items' => $names,
            ];
        }

        return $result;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildExperiences(ResumeVariant $variant): array
    {
        return $variant->items
            ->where('section', 'experience')
            ->sortBy(['sort_order', 'id'])
            ->map(function (ResumeItem $resumeItem): ?array {
                $exp = $resumeItem->itemable;
                if (! $exp instanceof Experience) {
                    return null;
                }

                $start = $exp->started_on?->format('M Y') ?? '';
                $end = $exp->ended_on?->format('M Y') ?? ($start !== '' ? 'Present' : '');
                $period = trim("{$start} – {$end}", ' –');

                $bullets = $exp->responsibilities
                    ->pluck('body')
                    ->filter()
                    ->values()
                    ->all();

                return [
                    'title' => $exp->title,
                    'organization' => $exp->organization,
                    'location' => $exp->location,
                    'period' => $period !== '' ? $period : null,
                    'summary' => $resumeItem->override_text ?: $exp->summary,
                    'bullets' => $bullets,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildProjects(ResumeVariant $variant): array
    {
        return $variant->items
            ->where('section', 'projects')
            ->sortBy(['sort_order', 'id'])
            ->map(function (ResumeItem $resumeItem): ?array {
                $project = $resumeItem->itemable;
                if (! $project instanceof Project) {
                    return null;
                }

                $start = $project->started_on?->format('M Y') ?? '';
                $end = $project->ended_on?->format('M Y') ?? ($start !== '' ? ucfirst($project->state) : '');
                $period = trim("{$start} – {$end}", ' –');

                return [
                    'title' => $project->title,
                    'role' => $project->role,
                    'period' => $period !== '' ? $period : null,
                    'url' => $project->live_url,
                    'description' => $resumeItem->override_text ?: ($project->outcome_line ?: $project->result),
                    'tools' => $project->tools->pluck('name')->values()->all(),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildEducation(ResumeVariant $variant): array
    {
        return $variant->items
            ->where('section', 'education')
            ->sortBy(['sort_order', 'id'])
            ->map(function (ResumeItem $resumeItem): ?array {
                $ed = $resumeItem->itemable;
                if (! $ed instanceof Education) {
                    return null;
                }

                $start = $ed->started_on?->format('Y') ?? '';
                $end = $ed->ended_on?->format('Y') ?? ($start !== '' ? 'Present' : '');
                $period = trim("{$start} – {$end}", ' –');

                return [
                    'qualification' => $ed->qualification,
                    'field' => $ed->field,
                    'institution' => $ed->institution,
                    'period' => $period !== '' ? $period : null,
                    'result' => $resumeItem->override_text ?: $ed->result,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildCertifications(ResumeVariant $variant): array
    {
        return $variant->items
            ->where('section', 'certifications')
            ->sortBy(['sort_order', 'id'])
            ->map(function (ResumeItem $resumeItem): ?array {
                $cert = $resumeItem->itemable;
                if (! $cert instanceof Certification) {
                    return null;
                }

                return [
                    'name' => $resumeItem->override_text ?: $cert->name,
                    'issuer' => $cert->issuer,
                    'issued_on' => $cert->issued_on?->format('M Y'),
                    'credential_url' => $cert->credential_url,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildAchievements(ResumeVariant $variant): array
    {
        return $variant->items
            ->where('section', 'achievements')
            ->sortBy(['sort_order', 'id'])
            ->map(function (ResumeItem $resumeItem): ?array {
                $ach = $resumeItem->itemable;
                if (! $ach instanceof Achievement) {
                    return null;
                }

                return [
                    'title' => $ach->title,
                    'awarded_by' => $ach->awarded_by,
                    'achieved_on' => $ach->achieved_on?->format('M Y'),
                    'description' => $resumeItem->override_text ?: $ach->description,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
