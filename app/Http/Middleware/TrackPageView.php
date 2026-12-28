<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use App\Support\TelegramNotifier;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $contentType = (string) $response->headers->get('Content-Type', '');

        if (
            ! $request->isMethod('GET')
            || $response->getStatusCode() !== 200
            || ($contentType !== '' && ! str_contains(strtolower($contentType), 'text/html'))
            || $request->user() !== null
            || $request->is('control', 'control/*', 'settings', 'settings/*', 'login', 'logout', 'up', 'sitemap.xml', 'robots.txt', 'resume/*/download', '_styleguide')
            || $this->isBot((string) $request->userAgent())
            || (SiteSetting::getValue('system_settings', [])['analytics_enabled'] ?? true) === false
        ) {
            return $response;
        }

        $today = now()->toDateString();
        $path = '/'.ltrim($request->path(), '/');
        if ($path === '//') {
            $path = '/';
        }

        DB::table('page_view_dailies')->upsert(
            [['date' => $today, 'path' => $path, 'views' => 1, 'unique_estimate' => 1, 'created_at' => now(), 'updated_at' => now()]],
            ['date', 'path'],
            ['views' => DB::raw('views + 1'), 'updated_at' => now()]
        );

        $referrer = (string) $request->headers->get('referer', '');
        $domain = $this->extractExternalDomain($referrer, $request->getHost());
        if ($domain !== null) {
            DB::table('referrer_dailies')->upsert(
                [['date' => $today, 'referrer_domain' => $domain, 'views' => 1, 'created_at' => now(), 'updated_at' => now()]],
                ['date', 'referrer_domain'],
                ['views' => DB::raw('views + 1'), 'updated_at' => now()]
            );
        }

        app()->terminating(function () use ($request, $path, $domain): void {
            app(TelegramNotifier::class)->sendVisitNotification($request, $path, $domain);
        });

        return $response;
    }

    private function isBot(string $userAgent): bool
    {
        if ($userAgent === '') {
            return false;
        }

        return (bool) preg_match('/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|lighthouse|curl|wget|python-requests/i', $userAgent);
    }

    private function extractExternalDomain(string $referrer, string $currentHost): ?string
    {
        if ($referrer === '') {
            return null;
        }

        $host = parse_url($referrer, PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return null;
        }

        $normalized = strtolower($host);
        if ($normalized === strtolower($currentHost)) {
            return null;
        }

        return substr($normalized, 0, 180);
    }
}
