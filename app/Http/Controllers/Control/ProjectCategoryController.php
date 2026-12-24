<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreProjectCategoryRequest;
use App\Models\ProjectCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ProjectCategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $categories = ProjectCategory::query()
            ->withCount('projects')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (ProjectCategory $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'sort_order' => $cat->sort_order,
                'projects_count' => $cat->projects_count,
            ])
            ->values();

        return Inertia::render('control/work/ProjectCategories', [
            'categories' => $categories,
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreProjectCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        ProjectCategory::query()->create($data);

        return back()->with('status', 'Project category saved.');
    }

    public function update(StoreProjectCategoryRequest $request, ProjectCategory $projectCategory): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $projectCategory->update($data);

        return back()->with('status', 'Project category updated.');
    }

    public function destroy(ProjectCategory $projectCategory): RedirectResponse
    {
        if ($projectCategory->projects()->withTrashed()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Cannot delete a category that still has projects (including archived/trashed projects).',
            ]);
        }

        $projectCategory->delete();

        return back()->with('status', 'Project category deleted.');
    }
}
