<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\DownloadDaily;
use App\Models\PageViewDaily;
use App\Models\ReferrerDaily;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $days = in_array((int) $request->integer('days', 30), [30, 90], true)
            ? (int) $request->integer('days', 30)
            : 30;

        $since = now()->subDays($days - 1)->toDateString();

        $totalViews = (int) PageViewDaily::query()->where('date', '>=', $since)->sum('views');
        $totalDownloads = (int) DownloadDaily::query()->where('date', '>=', $since)->sum('count');

        $topPages = PageViewDaily::query()
            ->select('path', DB::raw('SUM(views) as total_views'))
            ->where('date', '>=', $since)
            ->groupBy('path')
            ->orderByDesc('total_views')
            ->limit(15)
            ->get()
            ->map(fn ($row) => ['path' => $row->path, 'views' => (int) $row->total_views])
            ->values()
            ->all();

        $topReferrers = ReferrerDaily::query()
            ->select('referrer_domain', DB::raw('SUM(views) as total_views'))
            ->where('date', '>=', $since)
            ->groupBy('referrer_domain')
            ->orderByDesc('total_views')
            ->limit(15)
            ->get()
            ->map(fn ($row) => ['domain' => $row->referrer_domain, 'views' => (int) $row->total_views])
            ->values()
            ->all();

        $downloads = DownloadDaily::query()
            ->with('resumeVersion.variant')
            ->where('date', '>=', $since)
            ->get()
            ->groupBy('resume_version_id')
            ->map(function ($rows): array {
                $first = $rows->first();
                $version = $first?->resumeVersion;

                return [
                    'label' => ($version?->variant?->name ?? 'Variant').' (v'.($version?->version ?? '?').')',
                    'count' => (int) $rows->sum('count'),
                ];
            })
            ->sortByDesc('count')
            ->values()
            ->all();

        return Inertia::render('control/insights/Analytics', [
            'days' => $days,
            'totalViews' => $totalViews,
            'totalDownloads' => $totalDownloads,
            'topPages' => $topPages,
            'topReferrers' => $topReferrers,
            'downloads' => $downloads,
        ]);
    }
}
