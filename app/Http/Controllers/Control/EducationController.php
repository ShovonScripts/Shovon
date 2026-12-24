<?php

namespace App\Http\Controllers\Control;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreEducationRequest;
use App\Models\Education;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EducationController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = Profile::query()->first();

        $items = $profile
            ? $profile->educations()
                ->get()
                ->map(fn (Education $item) => [
                    'id' => $item->id,
                    'institution' => $item->institution,
                    'qualification' => $item->qualification,
                    'field' => $item->field,
                    'started_on' => $item->started_on?->format('Y-m-d'),
                    'ended_on' => $item->ended_on?->format('Y-m-d'),
                    'result' => $item->result,
                    'status' => $item->status->value,
                    'visibility' => $item->visibility->value,
                    'published_at' => $item->published_at?->format('Y-m-d\TH:i'),
                    'sort_order' => $item->sort_order,
                ])
                ->values()
            : collect();

        return Inertia::render('control/career/Education', [
            'hasProfile' => $profile !== null,
            'items' => $items,
            'canPublish' => $request->user()->can('publish-content'),
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreEducationRequest $request): RedirectResponse
    {
        $profile = Profile::query()->first();
        if (! $profile) {
            return back()->withErrors(['institution' => 'Create your profile first before adding education.']);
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

        $profile->educations()->create($data);

        return back()->with('status', 'Education saved.');
    }

    public function update(StoreEducationRequest $request, Education $education): RedirectResponse
    {
        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value
                && $education->status !== PublishStatus::Published
                && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = $education->published_at ?? now();
        }

        $education->update($data);

        return back()->with('status', 'Education updated.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        return back()->with('status', 'Education deleted.');
    }
}
