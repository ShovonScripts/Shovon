<?php

namespace App\Http\Controllers\Control;

use App\Enums\PublishStatus;
use App\Enums\SkillLevel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreSkillRequest;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\Certification;
use App\Models\CreativeWork;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SkillEvidence;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SkillController extends Controller
{
    public function index(Request $request): Response
    {
        $categories = SkillCategory::query()
            ->orderByDesc('is_lead')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'is_lead'])
            ->map(fn (SkillCategory $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'is_lead' => $cat->is_lead,
            ])
            ->values();

        $tools = Tool::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Tool $tool) => [
                'id' => $tool->id,
                'name' => $tool->name,
            ])
            ->values();

        $skills = Skill::query()
            ->with(['category:id,name', 'tools:id,name', 'evidences.evidenceable'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function (Skill $skill): array {
                $evidences = $skill->evidences->map(fn (SkillEvidence $ev) => [
                    'id' => $ev->id,
                    'type' => $ev->evidenceable_type,
                    'type_label' => $ev->targetTypeLabel(),
                    'title' => $ev->targetTitle(),
                    'note' => $ev->note,
                    'is_public' => $ev->isPubliclyVisible(),
                ])->values()->all();

                $hasPublicEvidence = $skill->hasPublicEvidence();

                return [
                    'id' => $skill->id,
                    'skill_category_id' => $skill->skill_category_id,
                    'category_name' => $skill->category?->name,
                    'name' => $skill->name,
                    'slug' => $skill->slug,
                    'level' => $skill->level?->value,
                    'level_label' => $skill->level?->label(),
                    'started_on' => $skill->started_on?->format('Y-m-d'),
                    'duration_label' => $skill->durationLabel(),
                    'description' => $skill->description,
                    'is_featured' => $skill->is_featured,
                    'status' => $skill->status->value,
                    'visibility' => $skill->visibility->value,
                    'published_at' => $skill->published_at?->format('Y-m-d\TH:i'),
                    'sort_order' => $skill->sort_order,
                    'tool_ids' => $skill->tools->pluck('id')->all(),
                    'tool_names' => $skill->tools->pluck('name')->all(),
                    'evidences' => $evidences,
                    'has_public_evidence' => $hasPublicEvidence,
                    'missing_evidence_warning' => $skill->is_featured && $skill->isPubliclyVisible() && ! $hasPublicEvidence,
                ];
            })
            ->values();

        $evidenceTargets = [
            ...Project::query()->orderBy('title')->get()->map(fn (Project $p) => [
                'type' => 'project',
                'type_label' => 'Project',
                'id' => $p->id,
                'title' => $p->title,
                'is_public' => $p->isPubliclyVisible(),
            ])->all(),
            ...CreativeWork::query()->orderBy('title')->get()->map(fn (CreativeWork $w) => [
                'type' => 'creative_work',
                'type_label' => 'Creative Work',
                'id' => $w->id,
                'title' => $w->title,
                'is_public' => $w->isPubliclyVisible(),
            ])->all(),
            ...Article::query()->orderBy('title')->get()->map(fn (Article $a) => [
                'type' => 'article',
                'type_label' => 'Article',
                'id' => $a->id,
                'title' => $a->title,
                'is_public' => $a->isPubliclyVisible(),
            ])->all(),
            ...Experience::query()->orderByDesc('started_on')->get()->map(fn (Experience $e) => [
                'type' => 'experience',
                'type_label' => 'Experience',
                'id' => $e->id,
                'title' => "{$e->title} — {$e->organization}",
                'is_public' => $e->isPubliclyVisible(),
            ])->all(),
            ...Certification::query()->orderBy('name')->get()->map(fn (Certification $c) => [
                'type' => 'certification',
                'type_label' => 'Certification',
                'id' => $c->id,
                'title' => $c->name,
                'is_public' => $c->isPubliclyVisible(),
            ])->all(),
            ...Achievement::query()->orderBy('title')->get()->map(fn (Achievement $a) => [
                'type' => 'achievement',
                'type_label' => 'Achievement',
                'id' => $a->id,
                'title' => $a->title,
                'is_public' => $a->isPubliclyVisible(),
            ])->all(),
        ];

        return Inertia::render('control/capabilities/Skills', [
            'categories' => $categories,
            'tools' => $tools,
            'skills' => $skills,
            'evidenceTargets' => $evidenceTargets,
            'levelOptions' => SkillLevel::options(),
            'canPublish' => $request->user()->can('publish-content'),
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreSkillRequest $request): RedirectResponse
    {
        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $toolIds = $data['tool_ids'] ?? [];
        unset($data['tool_ids']);

        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $skill = Skill::query()->create($data);
        $skill->tools()->sync($toolIds);

        return back()->with('status', 'Skill saved.');
    }

    public function update(StoreSkillRequest $request, Skill $skill): RedirectResponse
    {
        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value
                && $skill->status !== PublishStatus::Published
                && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $toolIds = $data['tool_ids'] ?? [];
        unset($data['tool_ids']);

        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = $skill->published_at ?? now();
        }

        $skill->update($data);
        $skill->tools()->sync($toolIds);

        return back()->with('status', 'Skill updated.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return back()->with('status', 'Skill deleted.');
    }
}
