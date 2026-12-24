<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreSkillCategoryRequest;
use App\Models\Profile;
use App\Models\SkillCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class SkillCategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = Profile::query()->first();

        $categories = $profile
            ? $profile->skillCategories()
                ->withCount('skills')
                ->get()
                ->map(fn (SkillCategory $cat) => [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                    'description' => $cat->description,
                    'is_lead' => $cat->is_lead,
                    'sort_order' => $cat->sort_order,
                    'visibility' => $cat->visibility->value,
                    'skills_count' => $cat->skills_count,
                ])
                ->values()
            : collect();

        return Inertia::render('control/capabilities/Categories', [
            'hasProfile' => $profile !== null,
            'categories' => $categories,
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreSkillCategoryRequest $request): RedirectResponse
    {
        $profile = Profile::query()->first();
        if (! $profile) {
            return back()->withErrors(['name' => 'Create your profile first before adding skill categories.']);
        }

        $data = $request->validated();
        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_lead'] = (bool) ($data['is_lead'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $profile->skillCategories()->create($data);

        return back()->with('status', 'Skill category saved.');
    }

    public function update(StoreSkillCategoryRequest $request, SkillCategory $skillCategory): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_lead'] = (bool) ($data['is_lead'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $skillCategory->update($data);

        return back()->with('status', 'Skill category updated.');
    }

    public function destroy(SkillCategory $skillCategory): RedirectResponse
    {
        if ($skillCategory->skills()->withTrashed()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Cannot delete a category that still contains skills (including archived/trashed skills).',
            ]);
        }

        $skillCategory->delete();

        return back()->with('status', 'Skill category deleted.');
    }
}
