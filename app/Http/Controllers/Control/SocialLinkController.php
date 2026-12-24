<?php

namespace App\Http\Controllers\Control;

use App\Actions\Identity\SaveSocialLink;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\StoreSocialLinkRequest;
use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SocialLinkController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = Profile::query()
            ->where('user_id', $request->user()->id)
            ->first();

        $links = $profile
            ? $profile->socialLinks()
                ->get(['id', 'platform', 'url', 'sort_order', 'is_visible'])
                ->map(fn (SocialLink $link) => [
                    'id' => $link->id,
                    'platform' => $link->platform,
                    'url' => $link->url,
                    'sort_order' => $link->sort_order,
                    'is_visible' => $link->is_visible,
                ])
                ->values()
            : collect();

        return Inertia::render('control/identity/SocialLinks', [
            'hasProfile' => $profile !== null,
            'links' => $links,
            'canDelete' => $request->user()->can('delete-content'),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreSocialLinkRequest $request, SaveSocialLink $action): RedirectResponse
    {
        $profile = Profile::query()
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $profile) {
            return back()->withErrors([
                'platform' => 'Create your profile first before adding social links.',
            ]);
        }

        $action->handle($profile, $request->validated());

        return back()->with('status', 'Social link added.');
    }

    public function update(StoreSocialLinkRequest $request, SocialLink $socialLink, SaveSocialLink $action): RedirectResponse
    {
        $action->handle($socialLink->profile, $request->validated(), $socialLink);

        return back()->with('status', 'Social link updated.');
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();

        return back()->with('status', 'Social link deleted.');
    }
}
