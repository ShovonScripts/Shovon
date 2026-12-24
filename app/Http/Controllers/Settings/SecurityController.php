<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SecurityController extends Controller
{
    /**
     * Display the user's security settings (2FA, passkeys, active sessions).
     */
    public function edit(Request $request): Response
    {
        $user = $request->user();
        $sessionId = $request->session()->getId();

        $passkeys = $user->passkeys()
            ->latest('created_at')
            ->get(['id', 'name', 'last_used_at', 'created_at'])
            ->map(fn ($passkey) => [
                'id' => $passkey->id,
                'name' => $passkey->name,
                'last_used_at' => $passkey->last_used_at?->toIso8601String(),
                'created_at' => $passkey->created_at?->toIso8601String(),
            ])
            ->values();

        $sessions = [];
        if (config('session.driver') === 'database') {
            $sessions = DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->getAuthIdentifier())
                ->orderByDesc('last_activity')
                ->get(['id', 'ip_address', 'user_agent', 'last_activity'])
                ->map(fn (object $session) => [
                    'id' => $session->id,
                    'ip_address' => $session->ip_address,
                    'user_agent' => $session->user_agent,
                    'is_current_device' => $session->id === $sessionId,
                    'last_active' => Carbon::createFromTimestamp((int) $session->last_activity)->diffForHumans(),
                ])
                ->values()
                ->all();
        }

        return Inertia::render('settings/Security', [
            'twoFactorEnabled' => $user->hasEnabledTwoFactorAuthentication(),
            'twoFactorPending' => filled($user->two_factor_secret) && is_null($user->two_factor_confirmed_at),
            'passkeys' => $passkeys,
            'sessions' => $sessions,
            'mfaRequiredNotice' => ! $user->hasMultiFactorEnabled(),
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Sign out of all other active browser sessions.
     */
    public function destroyOtherSessions(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        Auth::logoutOtherDevices($validated['password']);

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $request->user()->getAuthIdentifier())
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        return back()->with('status', 'Other browser sessions have been signed out.');
    }
}
