<?php

namespace App\Http\Controllers\Control;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreEducationRequest;
use App\Models\Education;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class EducationController extends Controller
{
    private const MEDIA_FIELDS = ['logo', 'logo_alt', 'remove_logo', 'campus', 'campus_alt', 'remove_campus'];

    public function index(Request $request): Response
    {
        $profile = Profile::query()->first();

        $items = $profile
            ? $profile->educations()
                ->with('media')
                ->get()
                ->map(function (Education $item): array {
                    $logo = $item->getFirstMedia('logo');
                    $campus = $item->getFirstMedia('campus');

                    return [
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
                        'logo_url' => $logo?->getUrl(),
                        'logo_alt' => (string) ($logo?->getCustomProperty('alt', '') ?? ''),
                        'campus_url' => $campus?->getUrl(),
                        'campus_alt' => (string) ($campus?->getCustomProperty('alt', '') ?? ''),
                    ];
                })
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

        $data = Arr::except($request->validated(), self::MEDIA_FIELDS);
        abort_if(
            $data['status'] === PublishStatus::Published->value && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $education = $profile->educations()->create($data);
        $this->syncMediaSlots($request, $education);

        return back()->with('status', 'Education saved.');
    }

    public function update(StoreEducationRequest $request, Education $education): RedirectResponse
    {
        $data = Arr::except($request->validated(), self::MEDIA_FIELDS);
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
        $this->syncMediaSlots($request, $education);

        return back()->with('status', 'Education updated.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        return back()->with('status', 'Education deleted.');
    }

    private function syncMediaSlots(StoreEducationRequest $request, Education $education): void
    {
        $slots = [
            [
                'collection' => 'logo',
                'file' => 'logo',
                'alt' => 'logo_alt',
                'remove' => 'remove_logo',
                'fallbackAlt' => "{$education->institution} logo",
            ],
            [
                'collection' => 'campus',
                'file' => 'campus',
                'alt' => 'campus_alt',
                'remove' => 'remove_campus',
                'fallbackAlt' => "{$education->institution} campus",
            ],
        ];

        foreach ($slots as $slot) {
            $shouldRemove = $request->boolean($slot['remove']);
            if ($shouldRemove) {
                $education->clearMediaCollection($slot['collection']);
            }

            $file = $request->file($slot['file']);
            $alt = trim((string) $request->input($slot['alt'], ''));
            $resolvedAlt = $alt !== '' ? $alt : $slot['fallbackAlt'];

            if ($file) {
                $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
                $education->addMedia($file)
                    ->usingFileName(Str::random(32).'.'.$extension)
                    ->withCustomProperties(['alt' => $resolvedAlt])
                    ->toMediaCollection($slot['collection']);
            } elseif (! $shouldRemove && $request->has($slot['alt'])) {
                $existing = $education->getFirstMedia($slot['collection']);
                if ($existing) {
                    $existing->setCustomProperty('alt', $resolvedAlt);
                    $existing->save();
                }
            }
        }
    }
}
