<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMultiFactorEnrolled
{
    /**
     * Require confirmed TOTP 2FA or at least one registered passkey before accessing Control Center.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasMultiFactorEnabled()) {
            return redirect()
                ->route('security.edit')
                ->with('status', 'Enable two-factor authentication or register a passkey before accessing Control Center.');
        }

        return $next($request);
    }
}
