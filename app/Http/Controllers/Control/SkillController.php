<?php

namespace App\Http\Controllers\Control;

use App\Enums\PublishStatus;
use App\Enums\SkillLevel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreSkillRequest;
use App\Models\Skill;
use App\Models\SkillCategory;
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
            ->with(['category:id,name', 'tools:id,name'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Skill $skill) => [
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
            ])
            ->values();

        return Inertia::render('control/capabilities/Skills', [
            'categories' => $categories,
            'tools' => $tools,
            'skills' => $skills,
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
