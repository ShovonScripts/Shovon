<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class NavigationItemController extends Controller
{
    public function index(Request $request): Response
    {
        $items = NavigationItem::query()
            ->orderBy('location')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (NavigationItem $item) => [
                'id' => $item->id,
                'location' => $item->location,
                'label' => $item->label,
                'url' => $item->url,
                'route_name' => $item->route_name,
                'is_enabled' => $item->is_enabled,
                'sort_order' => $item->sort_order,
            ])
            ->values()
            ->all();

        return Inertia::render('control/content/Navigation', [
            'items' => $items,
            'canDelete' => $request->user()?->can('delete-content') ?? false,
            'status' => session('status'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location' => ['required', 'string', Rule::in(['header', 'footer'])],
            'label' => ['required', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:255'],
            'is_enabled' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        NavigationItem::query()->create([
            'location' => $validated['location'],
            'label' => $validated['label'],
            'url' => $validated['url'],
            'is_enabled' => (bool) ($validated['is_enabled'] ?? true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return back()->with('status', 'Navigation item added.');
    }

    public function update(Request $request, NavigationItem $navigationItem): RedirectResponse
    {
        $validated = $request->validate([
            'is_enabled' => ['sometimes', 'boolean'],
            'label' => ['sometimes', 'string', 'max:80'],
            'url' => ['sometimes', 'string', 'max:255'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ]);

        $navigationItem->update($validated);

        return back()->with('status', 'Navigation item updated.');
    }

    public function destroy(NavigationItem $navigationItem): RedirectResponse
    {
        $navigationItem->delete();

        return back()->with('status', 'Navigation item deleted.');
    }
}
