<?php

namespace App\Http\Controllers\Public;

use App\Enums\Visibility;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Support\MediaHelper;
use App\Support\PublicPagination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InsightsController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = $request->string('category')->toString() ?: null;
        $activeType = $request->string('type')->toString() ?: null;

        $query = Article::query()
            ->published()
            ->with(['category', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($activeCategory) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $activeCategory));
        }

        if ($activeType && array_key_exists($activeType, Article::TYPES)) {
            $query->where('type', $activeType);
        }

        $paginator = $query->paginate(12)->withQueryString();

        $articles = $paginator
            ->getCollection()
            ->map(function (Article $article) {
                $cover = $article->getFirstMedia('cover');

                return [
                    'title' => $article->title,
                    'slug' => $article->slug,
                    'type_label' => Article::TYPES[$article->type] ?? ucfirst($article->type),
                    'category_name' => $article->category?->name,
                    'excerpt' => $article->excerpt,
                    'cover' => $cover ? MediaHelper::imagePayload($cover, $article->title) : null,
                    'published_at' => $article->published_at?->timezone('Asia/Dhaka')->format('M j, Y'),
                    'reading_minutes' => $article->readingMinutes(),
                    'url' => route('insights.show', ['slug' => $article->slug]),
                ];
            })
            ->values()
            ->all();

        $categories = ArticleCategory::query()
            ->whereHas('articles', fn ($q) => $q->published())
            ->orderBy('name')
            ->get(['name', 'slug'])
            ->map(fn (ArticleCategory $cat) => ['name' => $cat->name, 'slug' => $cat->slug])
            ->all();

        return view('public.insights.index', [
            'articles' => $articles,
            'pagination' => PublicPagination::fromPaginator($paginator),
            'categories' => $categories,
            'types' => Article::TYPES,
            'activeCategory' => $activeCategory,
            'activeType' => $activeType,
        ]);
    }

    public function show(string $slug): Response
    {
        $article = Article::query()
            ->publiclyAccessible()
            ->with(['category', 'media'])
            ->where('slug', $slug)
            ->firstOrFail();

        $cover = $article->getFirstMedia('cover');

        $response = response()->view('public.insights.show', [
            'article' => [
                'title' => $article->title,
                'url' => route('insights.show', ['slug' => $article->slug]),
                'type_label' => Article::TYPES[$article->type] ?? ucfirst($article->type),
                'category_name' => $article->category?->name,
                'excerpt' => $article->excerpt,
                'cover' => $cover ? MediaHelper::imagePayload($cover, $article->title) : null,
                'body_html' => $article->renderedBody(),
                'published_at' => $article->published_at?->timezone('Asia/Dhaka')->format('M j, Y'),
                'published_at_iso' => $article->published_at?->toAtomString(),
                'updated_at_iso' => $article->updated_at?->toAtomString(),
                'reading_minutes' => $article->readingMinutes(),
                'noindex' => $article->visibility === Visibility::Unlisted,
            ],
        ]);

        if ($article->visibility === Visibility::Unlisted) {
            $response->header('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
