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
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'lastmod' => null],
        ];

        $profile = Profile::query()->first();
        if ($profile) {
            $urls[] = ['loc' => route('about'), 'lastmod' => $profile->updated_at?->toAtomString()];
        }

        $skills = Skill::query()->published()->orderBy('slug')->get(['slug', 'updated_at']);
        if ($skills->isNotEmpty()) {
            $urls[] = ['loc' => route('expertise.index'), 'lastmod' => null];
            foreach ($skills as $skill) {
                $urls[] = ['loc' => route('expertise.show', ['slug' => $skill->slug]), 'lastmod' => $skill->updated_at?->toAtomString()];
            }
        }

        if (Experience::query()->published()->exists()) {
            $urls[] = ['loc' => route('experience'), 'lastmod' => null];
        }

        $projects = Project::query()->published()->orderBy('slug')->get(['slug', 'updated_at']);
        if ($projects->isNotEmpty()) {
            $urls[] = ['loc' => route('projects.index'), 'lastmod' => null];
            foreach ($projects as $project) {
                $urls[] = ['loc' => route('projects.show', ['slug' => $project->slug]), 'lastmod' => $project->updated_at?->toAtomString()];
            }
        }

        $resumes = ResumeVariant::query()
            ->where('visibility', Visibility::Public->value)
            ->whereHas('versions', fn ($q) => $q->where('is_public', true)->where('pdf_status', 'ready'))
            ->orderBy('slug')
            ->get(['slug', 'updated_at']);
        if ($resumes->isNotEmpty()) {
            $urls[] = ['loc' => route('resume.index'), 'lastmod' => null];
            foreach ($resumes as $resume) {
                $urls[] = ['loc' => route('resume.show', ['slug' => $resume->slug]), 'lastmod' => $resume->updated_at?->toAtomString()];
            }
        }

        if ($profile && ! empty($profile->public_email)) {
            $urls[] = ['loc' => route('contact.show'), 'lastmod' => null];
        }

        if (CreativeWork::query()->published()->exists()) {
            $urls[] = ['loc' => route('creative'), 'lastmod' => null];
        }

        $now = SiteSetting::getValue('now_page');
        if (! empty($now['is_published'])) {
            $urls[] = ['loc' => route('now'), 'lastmod' => $now['updated_at'] ?? null];
        }

        $articles = Article::query()->published()->orderBy('slug')->get(['slug', 'updated_at']);
        if ($articles->isNotEmpty()) {
            $urls[] = ['loc' => route('insights.index'), 'lastmod' => null];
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
            $content .= 'Sitemap: '.url('/sitemap.xml')."\n";
        }

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
