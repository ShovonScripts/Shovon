<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateResumePdfJob;
use App\Models\ResumeVariant;
use App\Models\ResumeVersion;
use App\Resume\ResumeSnapshotBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeVersionController extends Controller
{
    public function index(): Response
    {
        $variants = ResumeVariant::query()
            ->with(['items.itemable'])
            ->orderBy('name')
            ->get()
            ->map(function (ResumeVariant $variant): array {
                $nonPublicCount = $variant->items
                    ->filter(fn ($item) => ! $item->isPubliclyVisible())
                    ->count();

                return [
                    'id' => $variant->id,
                    'name' => $variant->name,
                    'slug' => $variant->slug,
                    'visibility' => $variant->visibility->value,
                    'next_version' => $variant->nextVersionNumber(),
                    'non_public_count' => $nonPublicCount,
                ];
            })
            ->values()
            ->all();

        $versions = ResumeVersion::query()
            ->with(['variant.profile', 'variant.items.itemable', 'creator'])
            ->orderByDesc('id')
            ->get()
            ->map(fn (ResumeVersion $version): array => [
                'id' => $version->id,
                'resume_variant_id' => $version->resume_variant_id,
                'variant_name' => $version->variant?->name ?? ($version->snapshot['variant']['name'] ?? 'Deleted variant'),
                'variant_slug' => $version->variant?->slug,
                'variant_visibility' => $version->variant?->visibility->value,
                'version' => $version->version,
                'label' => $version->label,
                'pdf_status' => $version->pdf_status,
                'pdf_error' => $version->pdf_error,
                'is_public' => $version->is_public,
                'profile_changed_since' => $version->hasProfileChangedSince(),
                'download_filename' => $version->downloadFilename(),
                'created_by_name' => $version->creator?->name,
                'created_at' => $version->created_at?->timezone('Asia/Dhaka')->format('M j, Y H:i'),
            ])
            ->values()
            ->all();

        return Inertia::render('control/resume/Versions', [
            'variants' => $variants,
            'versions' => $versions,
            'status' => session('status'),
        ]);
    }

    public function store(Request $request, ResumeVariant $resumeVariant, ResumeSnapshotBuilder $builder): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:120'],
            'make_public' => ['sometimes', 'boolean'],
            'confirm_non_public' => ['sometimes', 'boolean'],
        ]);

        $resumeVariant->load(['items.itemable']);

        $makePublic = (bool) ($validated['make_public'] ?? false);
        $confirmNonPublic = (bool) ($validated['confirm_non_public'] ?? false);

        $nonPublicCount = $resumeVariant->items
            ->filter(fn ($item) => ! $item->isPubliclyVisible())
            ->count();

        if ($makePublic && $nonPublicCount > 0 && ! $confirmNonPublic) {
            return back()->withErrors([
                'confirm_non_public' => "This variant includes {$nonPublicCount} draft, private, or unpermitted item(s). Confirm to include them in a public version.",
            ]);
        }

        $version = DB::transaction(function () use ($resumeVariant, $validated, $makePublic, $request, $builder): ResumeVersion {
            if ($makePublic) {
                $resumeVariant->versions()->update(['is_public' => false]);
            }

            $snapshot = $builder->build($resumeVariant);

            return ResumeVersion::query()->create([
                'resume_variant_id' => $resumeVariant->id,
                'version' => $resumeVariant->nextVersionNumber(),
                'label' => $validated['label'] ?? null,
                'snapshot' => $snapshot,
                'pdf_status' => 'pending',
                'is_public' => $makePublic,
                'created_by' => $request->user()?->id,
            ]);
        });

        GenerateResumePdfJob::dispatch($version->id);

        return back()->with('status', "Version {$version->version} created and queued for PDF generation.");
    }

    public function publish(ResumeVersion $resumeVersion): RedirectResponse
    {
        DB::transaction(function () use ($resumeVersion): void {
            ResumeVersion::query()
                ->where('resume_variant_id', $resumeVersion->resume_variant_id)
                ->update(['is_public' => false]);

            $resumeVersion->forceFill(['is_public' => true])->save();
        });

        return back()->with('status', "Version {$resumeVersion->version} is now the public version for this variant.");
    }

    public function retry(ResumeVersion $resumeVersion): RedirectResponse
    {
        $resumeVersion->forceFill([
            'pdf_status' => 'pending',
            'pdf_error' => null,
        ])->save();

        GenerateResumePdfJob::dispatch($resumeVersion->id);

        return back()->with('status', "PDF generation re-queued for version {$resumeVersion->version}.");
    }

    public function download(ResumeVersion $resumeVersion): StreamedResponse
    {
        abort_unless(
            $resumeVersion->pdf_path && Storage::disk('local')->exists($resumeVersion->pdf_path),
            404,
            'PDF file is not ready yet.'
        );

        return Storage::disk('local')->download(
            $resumeVersion->pdf_path,
            $resumeVersion->downloadFilename(),
            ['Content-Type' => 'application/pdf']
        );
    }
}
