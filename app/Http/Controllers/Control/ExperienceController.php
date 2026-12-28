<?php

namespace App\Http\Controllers\Control;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreExperienceRequest;
use App\Models\Experience;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExperienceController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = Profile::query()->first();

        $items = $profile
            ? $profile->experiences()
                ->with(['responsibilities', 'media'])
                ->get()
                ->map(fn (Experience $item) => [
                    'id' => $item->id,
                    'organization' => $item->organization,
                    'title' => $item->title,
                    'employment_type' => $item->employment_type,
                    'industry' => $item->industry,
                    'location' => $item->location,
                    'started_on' => $item->started_on?->format('Y-m-d'),
                    'ended_on' => $item->ended_on?->format('Y-m-d'),
                    'summary' => $item->summary,
                    'status' => $item->status->value,
                    'visibility' => $item->visibility->value,
                    'published_at' => $item->published_at?->format('Y-m-d\TH:i'),
                    'sort_order' => $item->sort_order,
                    'logo_url' => $item->getFirstMediaUrl('logo') ?: null,
                    'responsibilities' => $item->responsibilities->map(fn ($r) => [
                        'type' => $r->type,
                        'body' => $r->body,
                    ])->values()->all(),
                ])
                ->values()
            : collect();

        return Inertia::render('control/career/Experience', [
            'hasProfile' => $profile !== null,
            'items' => $items,
            'canPublish' => $request->user()->can('publish-content'),
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreExperienceRequest $request): RedirectResponse
    {
        $profile = Profile::query()->first();
        if (! $profile) {
            return back()->withErrors(['organization' => 'Create your profile first before adding experience.']);
        }

        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $responsibilities = $data['responsibilities'] ?? [];
        unset($data['responsibilities'], $data['logo'], $data['remove_logo']);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $experience = $profile->experiences()->create($data);
        $this->syncResponsibilities($experience, $responsibilities);

        if ($request->hasFile('logo')) {
            $experience->addMediaFromRequest('logo')->toMediaCollection('logo');
        }

        return back()->with('status', 'Experience saved.');
    }

    public function update(StoreExperienceRequest $request, Experience $experience): RedirectResponse
    {
        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value
                && $experience->status !== PublishStatus::Published
                && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $responsibilities = $data['responsibilities'] ?? [];
        $removeLogo = (bool) ($data['remove_logo'] ?? false);
        unset($data['responsibilities'], $data['logo'], $data['remove_logo']);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = $experience->published_at ?? now();
        }

        $experience->update($data);
        $this->syncResponsibilities($experience, $responsibilities);

        if ($removeLogo && ! $request->hasFile('logo')) {
            $experience->clearMediaCollection('logo');
        }
        if ($request->hasFile('logo')) {
            $experience->addMediaFromRequest('logo')->toMediaCollection('logo');
        }

        return back()->with('status', 'Experience updated.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return back()->with('status', 'Experience deleted.');
    }

    /**
     * @param  array<int, array{type: string, body: string}>  $items
     */
    private function syncResponsibilities(Experience $experience, array $items): void
    {
        $experience->responsibilities()->delete();

        foreach (array_values($items) as $index => $item) {
            $body = trim($item['body'] ?? '');
            if ($body === '') {
                continue;
            }

            $experience->responsibilities()->create([
                'type' => $item['type'],
                'body' => $body,
                'sort_order' => $index,
            ]);
        }
    }
}
