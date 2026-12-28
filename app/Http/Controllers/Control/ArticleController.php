<?php

namespace App\Http\Controllers\Control;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function index(Request $request): Response
    {
        $categories = ArticleCategory::query()
            ->withCount('articles')
            ->orderBy('name')
            ->get()
            ->map(fn (ArticleCategory $cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'articles_count' => $cat->articles_count,
            ])
            ->values()
            ->all();

        $articles = Article::query()
            ->with(['category', 'media'])
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (Article $article) => [
                'id' => $article->id,
                'article_category_id' => $article->article_category_id,
                'category_name' => $article->category?->name,
                'type' => $article->type,
                'title' => $article->title,
                'slug' => $article->slug,
                'excerpt' => $article->excerpt,
                'body_markdown' => $article->body_markdown,
                'status' => $article->status->value,
                'visibility' => $article->visibility->value,
                'published_at' => $article->published_at?->format('Y-m-d\TH:i'),
                'cover_url' => $article->getFirstMediaUrl('cover') ?: null,
            ])
            ->values()
            ->all();

        return Inertia::render('control/content/Articles', [
            'categories' => $categories,
            'articles' => $articles,
            'types' => Article::TYPES,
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
        while (ArticleCategory::query()->where('slug', $uniqueSlug)->exists()) {
            $uniqueSlug = "{$slug}-{$counter}";
            $counter++;
        }

        ArticleCategory::query()->create([
            'name' => $validated['name'],
            'slug' => $uniqueSlug,
        ]);

        return back()->with('status', 'Category created.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        if ($validated['status'] === PublishStatus::Published->value && ! $request->user()?->can('publish-content')) {
            return back()->withErrors(['status' => 'Only the owner can publish articles.']);
        }

        unset($validated['cover'], $validated['remove_cover']);

        $validated['slug'] = ! empty($validated['slug'])
            ? $validated['slug']
            : $this->uniqueSlug($validated['title']);

        if ($validated['status'] === PublishStatus::Published->value && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $article = Article::query()->create($validated);

        if ($request->hasFile('cover')) {
            $article->addMediaFromRequest('cover')->toMediaCollection('cover');
        }

        return back()->with('status', 'Article created.');
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $this->validateArticle($request, $article->id);

        if ($validated['status'] === PublishStatus::Published->value && ! $request->user()?->can('publish-content')) {
            return back()->withErrors(['status' => 'Only the owner can publish articles.']);
        }

        $removeCover = (bool) ($validated['remove_cover'] ?? false);
        unset($validated['cover'], $validated['remove_cover']);

        if (empty($validated['slug'])) {
            $validated['slug'] = $article->slug;
        }

        if ($validated['status'] === PublishStatus::Published->value && empty($validated['published_at']) && ! $article->published_at) {
            $validated['published_at'] = now();
        }

        $article->update($validated);

        if ($removeCover && ! $request->hasFile('cover')) {
            $article->clearMediaCollection('cover');
        }
        if ($request->hasFile('cover')) {
            $article->addMediaFromRequest('cover')->toMediaCollection('cover');
        }

        return back()->with('status', 'Article updated.');
    }

    public function previewMarkdown(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'markdown' => ['nullable', 'string', 'max:100000'],
        ]);

        $markdown = (string) ($validated['markdown'] ?? '');

        return response()->json([
            'html' => $markdown === '' ? '' : Article::renderMarkdown($markdown),
        ]);
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return back()->with('status', 'Article deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'article_category_id' => ['required', 'integer', 'exists:article_categories,id'],
            'type' => ['required', 'string', Rule::in(array_keys(Article::TYPES))],
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/', Rule::unique('articles', 'slug')->ignore($ignoreId)],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'body_markdown' => ['required', 'string', 'max:100000'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'visibility' => ['required', Rule::enum(Visibility::class)],
            'published_at' => ['nullable', 'date'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:3072'],
            'remove_cover' => ['nullable', 'boolean'],
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $counter = 2;

        while (Article::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
