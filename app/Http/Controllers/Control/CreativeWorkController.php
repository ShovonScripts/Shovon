<?php

namespace App\Http\Controllers\Control;

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Http\Controllers\Controller;
use App\Models\CreativeCategory;
use App\Models\CreativeWork;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CreativeWorkController extends Controller
{
    public function index(Request $request): Response
    {
        $categories = CreativeCategory::query()
            ->withCount('works')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (CreativeCategory $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'works_count' => $cat->works_count,
            ])
            ->values()
            ->all();

        $works = CreativeWork::query()
            ->with(['category', 'media'])
            ->orderBy('sort_order')
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (CreativeWork $work) => [
                'id' => $work->id,
                'creative_category_id' => $work->creative_category_id,
                'category_name' => $work->category?->name,
                'title' => $work->title,
                'slug' => $work->slug,
                'description' => $work->description,
                'video_url' => $work->video_url,
                'client_name' => $work->client_name,
                'permission_status' => $work->permission_status->value,
                'status' => $work->status->value,
                'visibility' => $work->visibility->value,
                'sort_order' => $work->sort_order,
                'gallery' => $work->getMedia('gallery')->map(fn (Media $m) => [
                    'id' => $m->id,
                    'url' => $m->getUrl(),
                    'alt' => (string) $m->getCustomProperty('alt', $work->title),
                ])->values()->all(),
            ])
            ->values()
            ->all();

        return Inertia::render('control/content/Creative', [
            'categories' => $categories,
            'works' => $works,
            'canPublish' => $request->user()?->can('publish-content') ?? false,
            'canDelete' => $request->user()?->can('delete-content') ?? false,
            'status' => session('status'),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $slug = Str::slug($validated['name']) ?: 'category';
        $uniqueSlug = $slug;
        $counter = 2;
        while (CreativeCategory::query()->where('slug', $uniqueSlug)->exists()) {
            $uniqueSlug = "{$slug}-{$counter}";
            $counter++;
        }

        CreativeCategory::query()->create([
            'name' => $validated['name'],
            'slug' => $uniqueSlug,
        ]);

        return back()->with('status', 'Creative category created.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateWork($request);

        if ($error = $this->checkPublishPermission($request, $validated)) {
            return back()->withErrors($error);
        }

        $validated['slug'] = ! empty($validated['slug'])
            ? $validated['slug']
            : $this->uniqueSlug($validated['title']);

        if ($validated['status'] === PublishStatus::Published->value) {
            $validated['published_at'] = now();
        }

        CreativeWork::query()->create($validated);

        return back()->with('status', 'Creative work created.');
    }

    public function update(Request $request, CreativeWork $creativeWork): RedirectResponse
    {
        $validated = $this->validateWork($request, $creativeWork->id);

        if ($error = $this->checkPublishPermission($request, $validated)) {
            return back()->withErrors($error);
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = $creativeWork->slug;
        }

        if ($validated['status'] === PublishStatus::Published->value && ! $creativeWork->published_at) {
            $validated['published_at'] = now();
        }

        $creativeWork->update($validated);

        return back()->with('status', 'Creative work updated.');
    }

    public function storeGallery(Request $request, CreativeWork $creativeWork): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp,avif', 'max:8192'],
            'alt' => ['required', 'string', 'max:200'],
        ]);

        $file = $validated['image'];
        $name = Str::random(24).'.'.strtolower($file->getClientOriginalExtension() ?: 'jpg');

        $creativeWork->addMedia($file)
            ->usingFileName($name)
            ->withCustomProperties(['alt' => $validated['alt']])
            ->toMediaCollection('gallery');

        return back()->with('status', 'Image added to gallery.');
    }

    public function destroyGallery(CreativeWork $creativeWork, Media $media): RedirectResponse
    {
        abort_unless($media->model_type === 'creative_work' && (int) $media->model_id === $creativeWork->id, 404);
        $media->delete();

        return back()->with('status', 'Image removed from gallery.');
    }

    public function destroy(CreativeWork $creativeWork): RedirectResponse
    {
        $creativeWork->delete();

        return back()->with('status', 'Creative work deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateWork(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'creative_category_id' => ['required', 'integer', 'exists:creative_categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/', Rule::unique('creative_works', 'slug')->ignore($ignoreId)],
            'description' => ['nullable', 'string', 'max:2000'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:160'],
            'permission_status' => ['required', Rule::enum(PermissionStatus::class)],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'visibility' => ['required', Rule::enum(Visibility::class)],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        if (! empty($validated['video_url']) && ! CreativeWork::resolveEmbedUrl($validated['video_url'])) {
            abort(redirect()->back()->withErrors([
                'video_url' => 'Only YouTube and Vimeo URLs are allowed for video embeds.',
            ])->withInput());
        }

        return $validated;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, string>|null
     */
    private function checkPublishPermission(Request $request, array $validated): ?array
    {
        if ($validated['status'] !== PublishStatus::Published->value) {
            return null;
        }

        if (! $request->user()?->can('publish-content')) {
            return ['status' => 'Only the owner can publish creative works.'];
        }

        $permission = PermissionStatus::from($validated['permission_status']);
        if (! $permission->allowsPublishing()) {
            return ['status' => 'Cannot publish while client permission is pending or denied.'];
        }

        return null;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'creative-work';
        $slug = $base;
        $counter = 2;

        while (CreativeWork::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
