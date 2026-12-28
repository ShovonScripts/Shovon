<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Skill;
use App\Support\PublicPagination;
use App\ViewModels\ProjectViewModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $selectedSlug = trim((string) $request->string('category'));

        $categories = ProjectCategory::query()
            ->whereHas('projects', fn ($q) => $q->published())
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug'])
            ->map(fn (ProjectCategory $cat) => [
                'name' => $cat->name,
                'slug' => $cat->slug,
            ])
            ->all();

        $paginator = Project::query()
            ->published()
            ->with(['category:id,name,slug', 'tools:id,name', 'media'])
            ->when($selectedSlug !== '', fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $selectedSlug)))
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('started_on')
            ->paginate(12)
            ->withQueryString();

        $projects = $paginator
            ->getCollection()
            ->map(fn (Project $project) => ProjectViewModel::card($project))
            ->values()
            ->all();

        return view('public.projects', [
            'categories' => $categories,
            'projects' => $projects,
            'pagination' => PublicPagination::fromPaginator($paginator),
            'selectedCategory' => $selectedSlug,
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::query()
            ->publiclyAccessible()
            ->where('slug', $slug)
            ->with(['category:id,name,slug', 'tools:id,name', 'media', 'skillEvidences.skill'])
            ->firstOrFail();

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

        return view('public.project', [
            'project' => ProjectViewModel::detail($project, $relatedSkills),
        ]);
    }
}
