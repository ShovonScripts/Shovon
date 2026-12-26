<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        if ($request->is('control', 'control/*', 'settings', 'settings/*', 'login', 'logout', 'up', 'sitemap.xml', 'robots.txt', 'favicon.ico', 'build/*', 'storage/*')) {
            return $next($request);
        }

        $normalized = Redirect::normalizePath($request->getPathInfo());
        $redirect = Redirect::query()->where('from_path', $normalized)->first();

        if ($redirect) {
            return redirect($redirect->to_path, in_array($redirect->code, [301, 302], true) ? $redirect->code : 301);
        }

        return $next($request);
    }
}
