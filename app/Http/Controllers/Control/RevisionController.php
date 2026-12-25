<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\Revision;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class RevisionController extends Controller
{
    public function index(): Response
    {
        $revisions = Revision::query()
            ->with(['user', 'revisionable'])
            ->latest('id')
            ->paginate(25)
            ->through(fn (Revision $rev) => [
                'id' => $rev->id,
                'type' => $rev->revisionable_type,
                'record_id' => $rev->revisionable_id,
                'user_name' => $rev->user?->name ?? 'System',
                'changed_keys' => array_keys($rev->data ?? []),
                'created_at' => $rev->created_at?->timezone('Asia/Dhaka')->format('M j, Y H:i'),
                'can_restore' => ! is_null($rev->revisionable),
            ]);

        return Inertia::render('control/system/Revisions', [
            'revisions' => $revisions,
            'status' => session('status'),
        ]);
    }

    public function restore(Revision $revision): RedirectResponse
    {
        if (! $revision->restore()) {
            return back()->withErrors(['revision' => 'Target record no longer exists.']);
        }

        return back()->with('status', "Revision #{$revision->id} restored.");
    }
}
