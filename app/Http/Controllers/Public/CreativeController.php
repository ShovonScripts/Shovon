<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CreativeCategory;
use App\Models\CreativeWork;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CreativeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $activeCategory = $request->string('category')->toString() ?: null;

        $query = CreativeWork::query()
            ->published()
            ->with(['category', 'media'])
            ->orderBy('sort_order')
            ->orderByDesc('published_at');

        if ($activeCategory) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $activeCategory));
        }

        $works = $query
            ->get()
            ->map(fn (CreativeWork $work) => [
                'title' => $work->title,
                'category_name' => $work->category?->name,
                'client_name' => $work->client_name,
                'description' => $work->description,
                'embed_url' => $work->embedUrl(),
                'gallery' => $work->getMedia('gallery')->map(fn (Media $m) => [
                    'url' => $m->getUrl(),
                    'alt' => (string) $m->getCustomProperty('alt', $work->title),
                ])->values()->all(),
            ])
            ->values()
            ->all();

        $categories = CreativeCategory::query()
            ->whereHas('works', fn ($q) => $q->published())
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['name', 'slug'])
            ->map(fn (CreativeCategory $cat) => ['name' => $cat->name, 'slug' => $cat->slug])
            ->all();

        return view('public.creative', [
            'works' => $works,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }
}
