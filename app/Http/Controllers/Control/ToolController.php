<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreToolRequest;
use App\Models\Tool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ToolController extends Controller
{
    public function index(Request $request): Response
    {
        $tools = Tool::query()
            ->withCount('skills')
            ->orderBy('name')
            ->get()
            ->map(fn (Tool $tool) => [
                'id' => $tool->id,
                'name' => $tool->name,
                'slug' => $tool->slug,
                'url' => $tool->url,
                'skills_count' => $tool->skills_count,
            ])
            ->values();

        return Inertia::render('control/capabilities/Tools', [
            'tools' => $tools,
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreToolRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);

        Tool::query()->create($data);

        return back()->with('status', 'Tool saved.');
    }

    public function update(StoreToolRequest $request, Tool $tool): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);

        $tool->update($data);

        return back()->with('status', 'Tool updated.');
    }

    public function destroy(Tool $tool): RedirectResponse
    {
        $tool->delete();

        return back()->with('status', 'Tool deleted.');
    }
}
