<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\Certification;
use App\Models\CreativeWork;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataExportController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('control/system/Export', [
            'counts' => [
                'experiences' => Experience::query()->count(),
                'skills' => Skill::query()->count(),
                'projects' => Project::query()->count(),
                'articles' => Article::query()->count(),
                'creative_works' => CreativeWork::query()->count(),
                'education' => Education::query()->count(),
                'certifications' => Certification::query()->count(),
                'achievements' => Achievement::query()->count(),
            ],
        ]);
    }

    public function json(): StreamedResponse
    {
        $payload = [
            'exported_at' => now()->toIso8601String(),
            'profile' => Profile::query()->with('socialLinks')->first()?->toArray(),
            'experiences' => Experience::query()->with('responsibilities')->orderBy('sort_order')->get()->toArray(),
            'education' => Education::query()->orderBy('sort_order')->get()->toArray(),
            'certifications' => Certification::query()->orderBy('sort_order')->get()->toArray(),
            'achievements' => Achievement::query()->orderBy('sort_order')->get()->toArray(),
            'skills' => Skill::query()->with(['category', 'tools', 'evidences'])->orderBy('sort_order')->get()->toArray(),
            'projects' => Project::query()->with(['category', 'tools'])->orderBy('sort_order')->get()->toArray(),
            'articles' => Article::query()->with('category')->get()->toArray(),
            'creative_works' => CreativeWork::query()->with('category')->orderBy('sort_order')->get()->toArray(),
        ];

        $filename = 'shovon-profile-export-'.now()->format('Y-m-d').'.json';

        return response()->streamDownload(function () use ($payload): void {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }, $filename, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        $dataset = $request->string('dataset')->toString() ?: 'projects';
        $allowed = ['experiences', 'skills', 'projects', 'articles'];
        if (! in_array($dataset, $allowed, true)) {
            $dataset = 'projects';
        }

        $filename = "shovon-{$dataset}-".now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($dataset): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            match ($dataset) {
                'experiences' => $this->writeExperiencesCsv($out),
                'skills' => $this->writeSkillsCsv($out),
                'articles' => $this->writeArticlesCsv($out),
                default => $this->writeProjectsCsv($out),
            };

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @param  resource  $out
     */
    private function writeExperiencesCsv($out): void
    {
        fputcsv($out, ['ID', 'Organization', 'Title', 'Industry', 'Location', 'Started On', 'Ended On', 'Status', 'Visibility']);
        foreach (Experience::query()->orderBy('sort_order')->cursor() as $row) {
            fputcsv($out, [
                $row->id,
                $row->organization,
                $row->title,
                $row->industry,
                $row->location,
                $row->started_on?->toDateString(),
                $row->ended_on?->toDateString(),
                $row->status->value,
                $row->visibility->value,
            ]);
        }
    }

    /**
     * @param  resource  $out
     */
    private function writeSkillsCsv($out): void
    {
        fputcsv($out, ['ID', 'Name', 'Slug', 'Level', 'Featured', 'Status', 'Visibility']);
        foreach (Skill::query()->orderBy('sort_order')->cursor() as $row) {
            fputcsv($out, [
                $row->id,
                $row->name,
                $row->slug,
                $row->level?->label(),
                $row->is_featured ? 'yes' : 'no',
                $row->status->value,
                $row->visibility->value,
            ]);
        }
    }

    /**
     * @param  resource  $out
     */
    private function writeProjectsCsv($out): void
    {
        fputcsv($out, ['ID', 'Title', 'Slug', 'State', 'Permission', 'Featured', 'Status', 'Visibility']);
        foreach (Project::query()->orderBy('sort_order')->cursor() as $row) {
            fputcsv($out, [
                $row->id,
                $row->title,
                $row->slug,
                $row->state,
                $row->permission_status->value,
                $row->is_featured ? 'yes' : 'no',
                $row->status->value,
                $row->visibility->value,
            ]);
        }
    }

    /**
     * @param  resource  $out
     */
    private function writeArticlesCsv($out): void
    {
        fputcsv($out, ['ID', 'Title', 'Slug', 'Type', 'Status', 'Visibility', 'Published At']);
        foreach (Article::query()->cursor() as $row) {
            fputcsv($out, [
                $row->id,
                $row->title,
                $row->slug,
                $row->type,
                $row->status->value,
                $row->visibility->value,
                $row->published_at?->toIso8601String(),
            ]);
        }
    }
}
