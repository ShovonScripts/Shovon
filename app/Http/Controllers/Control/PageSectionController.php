<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StorePageSectionRequest;
use App\Http\Requests\Control\UpdatePageSectionRequest;
use App\Models\PageSection;
use App\Sections\SectionRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PageSectionController extends Controller
{
    public function index(Request $request, SectionRegistry $registry): Response
    {
        $items = PageSection::query()
            ->where('page', 'home')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (PageSection $row) use ($registry): array {
                $definition = $registry->get($row->type);
                $defaultConfig = $definition?->defaultConfig() ?? [];

                return [
                    'id' => $row->id,
                    'type' => $row->type,
                    'label' => $definition?->label() ?? $row->type,
                    'description' => $definition?->description() ?? '',
                    'config' => array_merge($defaultConfig, $row->config ?? []),
                    'is_enabled' => $row->is_enabled,
                    'sort_order' => $row->sort_order,
                    'fields' => $definition?->fields() ?? [],
                ];
            })
            ->values()
            ->all();

        return Inertia::render('control/site/HomepageSections', [
            'items' => $items,
            'catalog' => $registry->catalog(),
            'canDelete' => $request->user()?->can('delete-content') ?? false,
            'status' => session('status'),
        ]);
    }

    public function initialize(SectionRegistry $registry): RedirectResponse
    {
        $registry->initializeDefaults('home');

        return back()->with('status', 'Default homepage sections initialized.');
    }

    public function store(StorePageSectionRequest $request, SectionRegistry $registry): RedirectResponse
    {
        $validated = $request->validated();
        $definition = $registry->get($validated['type']);
        $config = array_merge($definition?->defaultConfig() ?? [], $validated['config'] ?? []);

        $maxOrder = (int) PageSection::query()->where('page', 'home')->max('sort_order');

        PageSection::query()->create([
            'page' => 'home',
            'type' => $validated['type'],
            'config' => $config,
            'is_enabled' => (bool) ($validated['is_enabled'] ?? true),
            'sort_order' => $validated['sort_order'] ?? ($maxOrder + 10),
        ]);

        return back()->with('status', 'Section added to homepage.');
    }

    public function update(UpdatePageSectionRequest $request, PageSection $pageSection, SectionRegistry $registry): RedirectResponse
    {
        $validated = $request->validated();
        $updates = [];

        if (array_key_exists('is_enabled', $validated)) {
            $updates['is_enabled'] = (bool) $validated['is_enabled'];
        }

        if (array_key_exists('sort_order', $validated)) {
            $updates['sort_order'] = (int) $validated['sort_order'];
        }

        if (array_key_exists('config', $validated)) {
            $definition = $registry->get($pageSection->type);
            $updates['config'] = array_merge($definition?->defaultConfig() ?? [], $pageSection->config ?? [], $validated['config']);
        }

        $pageSection->update($updates);

        return back()->with('status', 'Section updated.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'exists:page_sections,id'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ($validated['ids'] as $index => $id) {
                PageSection::query()
                    ->where('id', $id)
                    ->where('page', 'home')
                    ->update(['sort_order' => ($index + 1) * 10]);
            }
        });

        return back()->with('status', 'Section order saved.');
    }

    public function destroy(PageSection $pageSection): RedirectResponse
    {
        $pageSection->delete();

        return back()->with('status', 'Section removed from homepage.');
    }
}
