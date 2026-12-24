<?php

namespace App\Http\Controllers\Control;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreAchievementRequest;
use App\Models\Achievement;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AchievementController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = Profile::query()->first();

        $items = $profile
            ? $profile->achievements()
                ->get()
                ->map(fn (Achievement $item) => [
                    'id' => $item->id,
                    'title' => $item->title,
                    'awarded_by' => $item->awarded_by,
                    'achieved_on' => $item->achieved_on?->format('Y-m-d'),
                    'description' => $item->description,
                    'status' => $item->status->value,
                    'visibility' => $item->visibility->value,
                    'published_at' => $item->published_at?->format('Y-m-d\TH:i'),
                    'sort_order' => $item->sort_order,
                ])
                ->values()
            : collect();

        return Inertia::render('control/career/Achievements', [
            'hasProfile' => $profile !== null,
            'items' => $items,
            'canPublish' => $request->user()->can('publish-content'),
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreAchievementRequest $request): RedirectResponse
    {
        $profile = Profile::query()->first();
        if (! $profile) {
            return back()->withErrors(['title' => 'Create your profile first before adding achievements.']);
        }

        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $profile->achievements()->create($data);

        return back()->with('status', 'Achievement saved.');
    }

    public function update(StoreAchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value
                && $achievement->status !== PublishStatus::Published
                && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = $achievement->published_at ?? now();
        }

        $achievement->update($data);

        return back()->with('status', 'Achievement updated.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $achievement->delete();

        return back()->with('status', 'Achievement deleted.');
    }
}
