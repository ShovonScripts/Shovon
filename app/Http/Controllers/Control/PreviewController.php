<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\Certification;
use App\Models\CreativeWork;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Support\MediaHelper;
use App\ViewModels\ProjectViewModel;
use App\ViewModels\SkillViewModel;
use Illuminate\Contracts\View\View;

class PreviewController extends Controller
{
    public function __invoke(string $type, int $id): View
    {
        if ($type === 'article') {
            return $this->article($id);
        }

        if ($type === 'project') {
            return $this->projectView($id);
        }

        if ($type === 'skill') {
            return $this->skillView($id);
        }

        $payload = match ($type) {
            'experience' => $this->experience($id),
            'education' => $this->education($id),
            'certification' => $this->certification($id),
            'achievement' => $this->achievement($id),
            'creative' => $this->creative($id),
            default => abort(404),
        };

        return view('public.preview', $payload);
    }

    private function projectView(int $id): View
    {
        $project = Project::query()
            ->with(['category:id,name,slug', 'tools:id,name', 'media', 'skillEvidences.skill'])
            ->findOrFail($id);

        $relatedSkills = $project->skillEvidences
            ->map(fn ($ev) => $ev->skill)
            ->filter(fn ($skill) => $skill instanceof Skill && $skill->isPubliclyVisible())
            ->unique('id')
            ->map(fn (Skill $skill) => [
                'name' => $skill->name,
                'slug' => $skill->slug,
                'url' => route('expertise.show', ['slug' => $skill->slug]),
            ])
            ->values()
            ->all();

        $detail = ProjectViewModel::detail($project, $relatedSkills);
        $detail['noindex'] = true;

        $isPublic = $project->isPubliclyVisible();
        $statusLabel = "{$project->status->value} / {$project->visibility->value} / permission: {$project->permission_status->value}";

        return view('public.project', [
            'project' => $detail,
            'previewBanner' => $isPublic
                ? "Preview mode — currently publicly visible ({$statusLabel})"
                : "Preview mode — not publicly visible ({$statusLabel})",
        ]);
    }

    private function skillView(int $id): View
    {
        $skill = Skill::query()
            ->with(['category:id,name,slug', 'tools:id,name', 'evidences.evidenceable'])
            ->findOrFail($id);

        $detail = SkillViewModel::detail($skill);
        $detail['noindex'] = true;

        $isPublic = $skill->isPubliclyVisible();
        $statusLabel = "{$skill->status->value} / {$skill->visibility->value}";

        return view('public.skill', [
            'skill' => $detail,
            'previewBanner' => $isPublic
                ? "Preview mode — currently publicly visible ({$statusLabel})"
                : "Preview mode — not publicly visible ({$statusLabel})",
        ]);
    }

    private function creative(int $id): array
    {
        $item = CreativeWork::query()->with('category')->findOrFail($id);

        return [
            'eyebrow' => 'Creative Work Preview',
            'title' => $item->title,
            'subtitle' => trim(implode(' · ', array_filter([$item->category?->name, $item->client_name]))),
            'statusLabel' => "{$item->status->value} / {$item->visibility->value} / permission: {$item->permission_status->value}",
            'meta' => $item->published_at?->format('M Y') ?? 'Draft',
            'location' => null,
            'body' => $item->description,
            'bullets' => array_values(array_filter([
                $item->video_url ? "Video: {$item->video_url}" : null,
            ])),
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }

    private function article(int $id): View
    {
        $article = Article::query()->with('category')->findOrFail($id);
        $isPublic = $article->isPubliclyVisible();

        return view('public.insights.show', [
            'article' => [
                'title' => $article->title,
                'url' => route('insights.show', ['slug' => $article->slug]),
                'type_label' => Article::TYPES[$article->type] ?? ucfirst($article->type),
                'category_name' => $article->category?->name,
                'excerpt' => $article->excerpt,
                'body_html' => $article->renderedBody(),
                'published_at' => $article->published_at?->timezone('Asia/Dhaka')->format('M j, Y'),
                'published_at_iso' => $article->published_at?->toAtomString(),
                'updated_at_iso' => $article->updated_at?->toAtomString(),
                'reading_minutes' => $article->readingMinutes(),
                'noindex' => true,
            ],
            'previewBanner' => $isPublic
                ? 'Preview mode — this article is published and visible publicly.'
                : 'Preview mode — this article is not public (noindex).',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function experience(int $id): array
    {
        $item = Experience::query()->with('responsibilities')->findOrFail($id);

        return [
            'eyebrow' => 'Experience Preview',
            'title' => $item->title,
            'subtitle' => $item->organization,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value}",
            'meta' => trim(($item->started_on?->format('M Y') ?? '').' — '.($item->ended_on?->format('M Y') ?? 'Current')),
            'location' => $item->location,
            'body' => $item->summary,
            'bullets' => $item->responsibilities->pluck('body')->all(),
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function education(int $id): array
    {
        $item = Education::query()->with('media')->findOrFail($id);
        $logo = $item->getFirstMedia('logo');
        $campus = $item->getFirstMedia('campus');

        return [
            'eyebrow' => 'Education Preview',
            'title' => $item->qualification,
            'subtitle' => $item->institution,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value}",
            'meta' => trim(($item->started_on?->format('Y') ?? '').' — '.($item->ended_on?->format('Y') ?? '')),
            'location' => $item->field,
            'body' => $item->result ? "Result: {$item->result}" : null,
            'bullets' => [],
            'logo' => $logo ? MediaHelper::imagePayload($logo, "{$item->institution} logo", 512, 512) : null,
            'campus' => $campus ? MediaHelper::imagePayload($campus, "{$item->institution} campus", 1200, 750) : null,
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function certification(int $id): array
    {
        $item = Certification::query()->findOrFail($id);

        return [
            'eyebrow' => 'Certification Preview',
            'title' => $item->name,
            'subtitle' => $item->issuer,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value}",
            'meta' => $item->issued_on?->format('M Y'),
            'location' => null,
            'body' => $item->credential_url,
            'bullets' => [],
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function achievement(int $id): array
    {
        $item = Achievement::query()->findOrFail($id);

        return [
            'eyebrow' => 'Achievement Preview',
            'title' => $item->title,
            'subtitle' => $item->awarded_by,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value}",
            'meta' => $item->achieved_on?->format('M Y'),
            'location' => null,
            'body' => $item->description,
            'bullets' => [],
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function project(int $id): array
    {
        $item = Project::query()->with('category:id,name')->findOrFail($id);

        return [
            'eyebrow' => 'Project Preview',
            'title' => $item->title,
            'subtitle' => $item->category?->name,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value} / permission: {$item->permission_status->value}",
            'meta' => trim(($item->started_on?->format('M Y') ?? '').' — '.($item->ended_on?->format('M Y') ?? $item->state)),
            'location' => $item->role,
            'body' => $item->outcome_line ?: $item->problem,
            'bullets' => array_values(array_filter([
                $item->problem ? "Problem: {$item->problem}" : null,
                $item->approach ? "Approach: {$item->approach}" : null,
                $item->result ? "Result: {$item->result}" : null,
            ])),
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }
}
