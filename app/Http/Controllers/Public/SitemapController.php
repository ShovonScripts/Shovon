<?php

namespace App\Http\Controllers\Public;

use App\Enums\Visibility;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CreativeWork;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ResumeVariant;
use App\Models\SeoMeta;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $noindexedPages = SeoMeta::query()
            ->where('noindex', true)
            ->whereNotNull('page_key')
            ->pluck('page_key')
            ->all();

        $isIndexable = static fn (string $pageKey): bool => ! in_array($pageKey, $noindexedPages, true);

        $profile = Profile::query()->first();
        $skills = Skill::query()->published()->orderBy('slug')->get(['slug', 'updated_at']);
        $latestExperienceAt = Experience::query()->published()->max('updated_at');
        $projects = Project::query()->published()->orderBy('slug')->get(['slug', 'updated_at']);
        $resumes = ResumeVariant::query()
            ->where('visibility', Visibility::Public->value)
            ->whereHas('versions', fn ($q) => $q->where('is_public', true)->where('pdf_status', 'ready'))
            ->orderBy('slug')
            ->get(['slug', 'updated_at']);
        $latestCreativeAt = CreativeWork::query()->published()->max('updated_at');
        $now = SiteSetting::getValue('now_page');
        $articles = Article::query()->published()->orderBy('slug')->get(['slug', 'updated_at']);

        $homeLastMod = collect([
            $profile?->updated_at,
            $latestExperienceAt ? Carbon::parse((string) $latestExperienceAt) : null,
            $projects->max('updated_at'),
            $skills->max('updated_at'),
        ])->filter()->max()?->toAtomString();

        $urls = [];

        if ($isIndexable('home')) {
            $urls[] = ['loc' => route('home'), 'lastmod' => $homeLastMod];
        }

        if ($profile && $isIndexable('about')) {
            $urls[] = ['loc' => route('about'), 'lastmod' => $profile->updated_at?->toAtomString()];
        }

        if ($skills->isNotEmpty()) {
            if ($isIndexable('expertise')) {
                $urls[] = ['loc' => route('expertise.index'), 'lastmod' => $skills->max('updated_at')?->toAtomString()];
            }
            foreach ($skills as $skill) {
                $urls[] = ['loc' => route('expertise.show', ['slug' => $skill->slug]), 'lastmod' => $skill->updated_at?->toAtomString()];
            }
        }

        if ($latestExperienceAt && $isIndexable('experience')) {
            $urls[] = ['loc' => route('experience'), 'lastmod' => Carbon::parse((string) $latestExperienceAt)->toAtomString()];
        }

        if ($projects->isNotEmpty()) {
            if ($isIndexable('projects')) {
                $urls[] = ['loc' => route('projects.index'), 'lastmod' => $projects->max('updated_at')?->toAtomString()];
            }
            foreach ($projects as $project) {
                $urls[] = ['loc' => route('projects.show', ['slug' => $project->slug]), 'lastmod' => $project->updated_at?->toAtomString()];
            }
        }

        if ($resumes->isNotEmpty()) {
            if ($isIndexable('resume')) {
                $urls[] = ['loc' => route('resume.index'), 'lastmod' => $resumes->max('updated_at')?->toAtomString()];
            }
            foreach ($resumes as $resume) {
                $urls[] = ['loc' => route('resume.show', ['slug' => $resume->slug]), 'lastmod' => $resume->updated_at?->toAtomString()];
            }
        }

        if ($profile && ! empty($profile->public_email) && $isIndexable('contact')) {
            $urls[] = ['loc' => route('contact.show'), 'lastmod' => $profile->updated_at?->toAtomString()];
        }

        if ($latestCreativeAt && $isIndexable('creative')) {
            $urls[] = ['loc' => route('creative'), 'lastmod' => Carbon::parse((string) $latestCreativeAt)->toAtomString()];
        }

        if (! empty($now['is_published']) && $isIndexable('now')) {
            $urls[] = ['loc' => route('now'), 'lastmod' => $now['updated_at'] ?? null];
        }

        if ($articles->isNotEmpty()) {
            if ($isIndexable('insights')) {
                $urls[] = ['loc' => route('insights.index'), 'lastmod' => $articles->max('updated_at')?->toAtomString()];
            }
            foreach ($articles as $article) {
                $urls[] = ['loc' => route('insights.show', ['slug' => $article->slug]), 'lastmod' => $article->updated_at?->toAtomString()];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $entry) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($entry['loc'])."</loc>\n";
            if (! empty($entry['lastmod'])) {
                $xml .= '    <lastmod>'.e($entry['lastmod'])."</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        if (app()->environment('staging')) {
            $content = "User-agent: *\nDisallow: /\n";
        } else {
            $content = "User-agent: *\n";
            $content .= "Disallow: /control\n";
            $content .= "Disallow: /settings\n";
            $content .= "Disallow: /login\n";
            $content .= "Disallow: /forgot-password\n";
            $content .= "Disallow: /reset-password\n";
            $content .= "Disallow: /two-factor-challenge\n";
            $content .= "Disallow: /preview\n";
            $content .= "Disallow: /resume/*/download\n";
            $content .= 'Sitemap: '.url('/sitemap.xml')."\n";
        }

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
