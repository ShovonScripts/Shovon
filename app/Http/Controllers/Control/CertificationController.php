<?php

namespace App\Http\Controllers\Control;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreCertificationRequest;
use App\Models\Certification;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CertificationController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = Profile::query()->first();

        $items = $profile
            ? $profile->certifications()
                ->get()
                ->map(fn (Certification $item) => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'issuer' => $item->issuer,
                    'issued_on' => $item->issued_on?->format('Y-m-d'),
                    'expires_on' => $item->expires_on?->format('Y-m-d'),
                    'credential_url' => $item->credential_url,
                    'status' => $item->status->value,
                    'visibility' => $item->visibility->value,
                    'published_at' => $item->published_at?->format('Y-m-d\TH:i'),
                    'sort_order' => $item->sort_order,
                ])
                ->values()
            : collect();

        return Inertia::render('control/career/Certifications', [
            'hasProfile' => $profile !== null,
            'items' => $items,
            'canPublish' => $request->user()->can('publish-content'),
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreCertificationRequest $request): RedirectResponse
    {
        $profile = Profile::query()->first();
        if (! $profile) {
            return back()->withErrors(['name' => 'Create your profile first before adding certifications.']);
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

        $profile->certifications()->create($data);

        return back()->with('status', 'Certification saved.');
    }

    public function update(StoreCertificationRequest $request, Certification $certification): RedirectResponse
    {
        $data = $request->validated();
        abort_if(
            $data['status'] === PublishStatus::Published->value
                && $certification->status !== PublishStatus::Published
                && ! $request->user()->can('publish-content'),
            403,
            'Only the owner can publish content.'
        );

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['status'] === PublishStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = $certification->published_at ?? now();
        }

        $certification->update($data);

        return back()->with('status', 'Certification updated.');
    }

    public function destroy(Certification $certification): RedirectResponse
    {
        $certification->delete();

        return back()->with('status', 'Certification deleted.');
    }
}
