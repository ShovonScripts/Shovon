<?php

namespace App\Http\Controllers\Control;

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreProjectGalleryRequest;
use App\Http\Requests\Control\StoreProjectRequest;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = Profile::query()->first();

        $categories = ProjectCategory::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (ProjectCategory $cat) => ['id' => $cat->id, 'name' => $cat->name])
            ->values();

        $experiences = Experience::query()
            ->orderBy('sort_order')
            ->orderByDesc('started_on')
            ->get(['id', 'title', 'organization'])
            ->map(fn (Experience $exp) => [
                'id' => $exp->id,
                'label' => "{$exp->title} — {$exp->organization}",
            ])
            ->values();

        $tools = Tool::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Tool $tool) => ['id' => $tool->id, 'name' => $tool->name])
            ->values();

        $projects = Project::query()
            ->with(['category:id,name', 'experience:id,title,organization', 'tools:id,name', 'media'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('started_on')
            ->get()
            ->map(fn (Project $project) => [
                'id' => $project->id,
                'project_category_id' => $project->project_category_id,
                'category_name' => $project->category?->name,
                'experience_id' => $project->experience_id,
                'title' => $project->title,
                'slug' => $project->slug,
                'outcome_line' => $project->outcome_line,
                'role' => $project->role,
                'problem' => $project->problem,
                'constraints' => $project->constraints,
                'approach' => $project->approach,
                'contribution' => $project->contribution,
                'result' => $project->result,
                'retrospective' => $project->retrospective,
                'started_on' => $project->started_on?->format('Y-m-d'),
                'ended_on' => $project->ended_on?->format('Y-m-d'),
                'state' => $project->state,
                'live_url' => $project->live_url,
                'repo_url' => $project->repo_url,
                'permission_status' => $project->permission_status->value,
                'permission_label' => $project->permission_status->label(),
                'is_featured' => $project->is_featured,
                'status' => $project->status->value,
                'visibility' => $project->visibility->value,
                'published_at' => $project->published_at?->format('Y-m-d\TH:i'),
                'sort_order' => $project->sort_order,
                'tool_ids' => $project->tools->pluck('id')->all(),
                'tool_names' => $project->tools->pluck('name')->all(),
                'gallery' => $project->getMedia('gallery')->map(fn (Media $m) => [
                    'id' => $m->id,
                    'url' => $m->getUrl(),
                    'alt' => (string) $m->getCustomProperty('alt', $project->title),
                    'file_name' => $m->file_name,
                ])->values()->all(),
            ])
            ->values();

        return Inertia::render('control/work/Projects', [
            'hasProfile' => $profile !== null,
            'categories' => $categories,
            'experiences' => $experiences,
            'tools' => $tools,
            'projects' => $projects,
            'permissionOptions' => PermissionStatus::options(),
            'canPublish' => $request->user()->can('publish-content'),
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $profile = Profile::query()->first();
        if (! $profile) {
            return back()->withErrors(['title' => 'Create your profile first before adding projects.']);
        }

        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $toolIds = $data['tool_ids'] ?? [];
        unset($data['tool_ids']);

        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $project = $profile->projects()->create($data);
        $project->tools()->sync($toolIds);

        return back()->with('status', 'Project saved.');
    }

    public function update(StoreProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value
                && $project->status !== PublishStatus::Published
                && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $toolIds = $data['tool_ids'] ?? [];
        unset($data['tool_ids']);

        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = $project->published_at ?? now();
        }

        $project->update($data);
        $project->tools()->sync($toolIds);

        return back()->with('status', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return back()->with('status', 'Project deleted.');
    }

    public function storeGallery(StoreProjectGalleryRequest $request, Project $project): RedirectResponse
    {
        $file = $request->file('image');
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');

        $project->addMedia($file)
            ->usingFileName(Str::random(32).'.'.$extension)
            ->withCustomProperties(['alt' => trim((string) $request->string('alt'))])
            ->toMediaCollection('gallery');

        return back()->with('status', 'Gallery image added.');
    }

    public function destroyGallery(Project $project, Media $media): RedirectResponse
    {
        abort_unless(
            $media->model_type === $project->getMorphClass()
                && (int) $media->model_id === (int) $project->id
                && $media->collection_name === 'gallery',
            404
        );

        $media->delete();

        return back()->with('status', 'Gallery image removed.');
    }
}
