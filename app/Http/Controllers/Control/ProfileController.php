<?php

namespace App\Http\Controllers\Control;

use App\Actions\Identity\UpsertProfile;
use App\Http\Controllers\Controller;
use App\Http\Requests\Control\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        $profile = Profile::query()
            ->with('media')
            ->where('user_id', $request->user()->id)
            ->first();

        $portrait = $profile?->getFirstMedia('portrait');

        return Inertia::render('control/identity/Profile', [
            'profile' => $profile ? [
                'id' => $profile->id,
                'full_name' => $profile->full_name,
                'slug' => $profile->slug,
                'headline' => $profile->headline,
                'subheadline' => $profile->subheadline,
                'short_bio' => $profile->short_bio,
                'long_bio' => $profile->long_bio,
                'city' => $profile->city,
                'country' => $profile->country,
                'public_email' => $profile->public_email,
                'phone' => $profile->phone,
                'availability' => $profile->availability,
                'portrait_url' => $portrait?->getUrl(),
                'portrait_alt' => $portrait?->getCustomProperty('alt', ''),
            ] : null,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function update(UpdateProfileRequest $request, UpsertProfile $action): RedirectResponse
    {
        $action->handle(
            $request->user(),
            $request->validated(),
            $request->file('portrait'),
            $request->boolean('remove_portrait'),
        );

        return back()->with('status', 'Profile saved.');
    }
}
