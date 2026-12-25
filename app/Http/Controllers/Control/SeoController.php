<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use App\Models\SeoMeta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SeoController extends Controller
{
    public function index(Request $request): Response
    {
        $existing = SeoMeta::query()
            ->whereIn('page_key', array_keys(SeoMeta::PAGE_KEYS))
            ->get()
            ->keyBy('page_key');

        $pages = [];
        foreach (SeoMeta::PAGE_KEYS as $key => $label) {
            $meta = $existing->get($key);
            $pages[] = [
                'page_key' => $key,
                'label' => $label,
                'title' => $meta?->title ?? '',
                'description' => $meta?->description ?? '',
                'canonical_url' => $meta?->canonical_url ?? '',
                'noindex' => (bool) ($meta?->noindex ?? false),
            ];
        }

        $redirects = Redirect::query()
            ->orderBy('from_path')
            ->get()
            ->map(fn (Redirect $r): array => [
                'id' => $r->id,
                'from_path' => $r->from_path,
                'to_path' => $r->to_path,
                'code' => $r->code,
            ])
            ->values()
            ->all();

        return Inertia::render('control/site/Seo', [
            'pages' => $pages,
            'redirects' => $redirects,
            'canDelete' => $request->user()?->can('delete-content') ?? false,
            'status' => session('status'),
        ]);
    }

    public function upsertPage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'page_key' => ['required', 'string', Rule::in(array_keys(SeoMeta::PAGE_KEYS))],
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'noindex' => ['sometimes', 'boolean'],
        ]);

        SeoMeta::query()->updateOrCreate(
            ['page_key' => $validated['page_key']],
            [
                'title' => $validated['title'] ?? null,
                'description' => $validated['description'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'noindex' => (bool) ($validated['noindex'] ?? false),
            ]
        );

        return back()->with('status', 'SEO settings saved.');
    }

    public function storeRedirect(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_path' => ['required', 'string', 'max:255'],
            'to_path' => ['required', 'string', 'max:255'],
            'code' => ['required', 'integer', Rule::in([301, 302])],
        ]);

        $fromPath = Redirect::normalizePath($validated['from_path']);
        $toPath = str_starts_with($validated['to_path'], 'http://') || str_starts_with($validated['to_path'], 'https://')
            ? $validated['to_path']
            : Redirect::normalizePath($validated['to_path']);

        if ($fromPath === $toPath) {
            return back()->withErrors(['to_path' => 'Destination path cannot be the same as the source path.']);
        }

        if (Redirect::query()->where('from_path', $fromPath)->exists()) {
            return back()->withErrors(['from_path' => 'A redirect for this source path already exists.']);
        }

        Redirect::query()->create([
            'from_path' => $fromPath,
            'to_path' => $toPath,
            'code' => (int) $validated['code'],
        ]);

        return back()->with('status', 'Redirect created.');
    }

    public function destroyRedirect(Redirect $redirect): RedirectResponse
    {
        $redirect->delete();

        return back()->with('status', 'Redirect deleted.');
    }
}
