<?php

namespace App\Http\Controllers\Public;

use App\Enums\Visibility;
use App\Http\Controllers\Controller;
use App\Models\ResumeVariant;
use App\Models\ResumeVersion;
use App\Support\TelegramNotifier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeController extends Controller
{
    public function index(): View
    {
        $variants = ResumeVariant::query()
            ->where('visibility', Visibility::Public->value)
            ->whereHas('versions', fn ($q) => $q->where('is_public', true)->where('pdf_status', 'ready'))
            ->with(['versions' => fn ($q) => $q->where('is_public', true)->where('pdf_status', 'ready')->latest('id')])
            ->orderBy('name')
            ->get()
            ->map(function (ResumeVariant $variant): array {
                $version = $variant->versions->first();

                return [
                    'name' => $variant->name,
                    'slug' => $variant->slug,
                    'headline' => $version?->snapshot['header']['headline'] ?? $variant->headline,
                    'summary' => $version?->snapshot['summary'] ?? $variant->summary,
                    'version' => $version?->version,
                    'updated_at' => $version?->created_at?->timezone('Asia/Dhaka')->format('M j, Y'),
                    'view_url' => route('resume.show', ['slug' => $variant->slug]),
                    'download_url' => route('resume.download', ['slug' => $variant->slug]),
                ];
            })
            ->values()
            ->all();

        return view('public.resume.index', [
            'variants' => $variants,
        ]);
    }

    public function show(string $slug): Response
    {
        [$variant, $version] = $this->resolvePublicVariantAndVersion($slug);

        $allVariants = ResumeVariant::query()
            ->where('visibility', Visibility::Public->value)
            ->whereHas('versions', fn ($q) => $q->where('is_public', true)->where('pdf_status', 'ready'))
            ->orderBy('name')
            ->get()
            ->map(fn (ResumeVariant $v) => [
                'name' => $v->name,
                'slug' => $v->slug,
                'active' => $v->id === $variant->id,
                'url' => route('resume.show', ['slug' => $v->slug]),
            ])
            ->values()
            ->all();

        $response = response()->view('public.resume.show', [
            'variant' => [
                'name' => $variant->name,
                'slug' => $variant->slug,
                'version' => $version->version,
                'updated_at' => $version->created_at?->timezone('Asia/Dhaka')->format('M j, Y'),
                'download_url' => route('resume.download', ['slug' => $variant->slug]),
                'noindex' => $variant->visibility === Visibility::Unlisted,
            ],
            'snapshot' => $version->snapshot,
            'variants' => $allVariants,
        ]);

        if ($variant->visibility === Visibility::Unlisted) {
            $response->header('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    public function download(Request $request, string $slug): StreamedResponse
    {
        [$variant, $version] = $this->resolvePublicVariantAndVersion($slug);

        abort_unless(
            $version->pdf_path && Storage::disk('local')->exists($version->pdf_path),
            404
        );

        if (! auth()->check()) {
            DB::table('download_dailies')->upsert(
                [['date' => now()->toDateString(), 'resume_version_id' => $version->id, 'count' => 1, 'created_at' => now(), 'updated_at' => now()]],
                ['date', 'resume_version_id'],
                ['count' => DB::raw('count + 1'), 'updated_at' => now()]
            );

            app()->terminating(function () use ($variant, $version, $request): void {
                app(TelegramNotifier::class)->sendResumeDownload($variant, $version, $request);
            });
        }

        return Storage::disk('local')->download(
            $version->pdf_path,
            $version->downloadFilename(),
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * @return array{0: ResumeVariant, 1: ResumeVersion}
     */
    private function resolvePublicVariantAndVersion(string $slug): array
    {
        $variant = ResumeVariant::query()
            ->where('slug', $slug)
            ->whereIn('visibility', [Visibility::Public->value, Visibility::Unlisted->value])
            ->firstOrFail();

        $version = $variant->versions()
            ->where('is_public', true)
            ->where('pdf_status', 'ready')
            ->firstOrFail();

        return [$variant, $version];
    }
}
