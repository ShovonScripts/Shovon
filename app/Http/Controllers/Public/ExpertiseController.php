<?php

namespace App\Http\Controllers\Public;

use App\Enums\Visibility;
use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\ViewModels\SkillViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ExpertiseController extends Controller
{
    public function index(Request $request): View
    {
        $selectedSlug = trim((string) $request->string('category'));

        $allCategories = SkillCategory::query()
            ->where('visibility', Visibility::Public->value)
            ->orderByDesc('is_lead')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->with([
                'skills' => fn ($query) => $query
                    ->published()
                    ->with(['category:id,name,slug', 'tools:id,name', 'evidences.evidenceable'])
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order')
                    ->orderBy('name'),
            ])
            ->get()
            ->filter(fn (SkillCategory $cat) => $cat->skills->isNotEmpty())
            ->values();

        $filterOptions = $allCategories->map(fn (SkillCategory $cat) => [
            'name' => $cat->name,
            'slug' => $cat->slug,
        ])->all();

        $categories = $allCategories
            ->when($selectedSlug !== '', fn ($col) => $col->where('slug', $selectedSlug))
            ->map(fn (SkillCategory $cat) => [
                'name' => $cat->name,
                'slug' => $cat->slug,
                'description' => $cat->description,
                'is_lead' => $cat->is_lead,
                'skills' => $cat->skills->map(fn (Skill $skill) => SkillViewModel::summary($skill))->values()->all(),
            ])
            ->values()
            ->all();

        return view('public.expertise', [
            'categories' => $categories,
            'filterOptions' => $filterOptions,
            'selectedCategory' => $selectedSlug,
        ]);
    }

    public function show(string $slug): View
    {
        $skill = Skill::query()
            ->publiclyAccessible()
            ->where('slug', $slug)
            ->with(['category:id,name,slug', 'tools:id,name', 'evidences.evidenceable'])
            ->firstOrFail();

        return view('public.skill', [
            'skill' => SkillViewModel::detail($skill),
        ]);
    }
}
