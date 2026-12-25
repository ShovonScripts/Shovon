<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NowController extends Controller
{
    public function edit(): Response
    {
        $now = SiteSetting::getValue('now_page', [
            'title' => 'Now',
            'body_markdown' => '',
            'is_published' => false,
            'updated_at' => null,
        ]);

        return Inertia::render('control/content/Now', [
            'now' => $now,
            'status' => session('status'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'body_markdown' => ['required', 'string', 'max:20000'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        SiteSetting::setValue('now_page', [
            'title' => $validated['title'],
            'body_markdown' => $validated['body_markdown'],
            'is_published' => (bool) ($validated['is_published'] ?? false),
            'updated_at' => now()->timezone('Asia/Dhaka')->format('M j, Y'),
        ]);

        return back()->with('status', 'Now page saved.');
    }
}
