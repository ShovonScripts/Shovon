<?php

namespace App\Jobs;

use App\Models\ResumeVersion;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;
use Throwable;

class GenerateResumePdfJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public function __construct(public readonly int $resumeVersionId) {}

    public function handle(): void
    {
        $version = ResumeVersion::query()->find($this->resumeVersionId);
        if (! $version) {
            return;
        }

        $version->forceFill([
            'pdf_status' => 'generating',
            'pdf_error' => null,
        ])->save();

        try {
            $html = view('resume.ats-classic', [
                'snapshot' => $version->snapshot,
                'isPreview' => false,
                'forPdf' => true,
            ])->render();

            $tempDir = storage_path('app/mpdf-tmp');
            if (! File::isDirectory($tempDir)) {
                File::makeDirectory($tempDir, 0755, true);
            }

            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 14,
                'margin_bottom' => 14,
                'tempDir' => $tempDir,
                'autoScriptToLang' => true,
                'autoLangToFont' => true,
            ]);

            $mpdf->SetTitle(($version->snapshot['header']['full_name'] ?? 'Resume').' — '.($version->snapshot['variant']['name'] ?? 'Resume'));
            $mpdf->WriteHTML($html);

            $pdfBinary = $mpdf->Output('', Destination::STRING_RETURN);
            $path = "resumes/{$version->resume_variant_id}/v-{$version->version}.pdf";

            Storage::disk('local')->put($path, $pdfBinary);

            $version->forceFill([
                'pdf_path' => $path,
                'pdf_status' => 'ready',
                'pdf_error' => null,
            ])->save();
        } catch (Throwable $exception) {
            $version->forceFill([
                'pdf_status' => 'failed',
                'pdf_error' => $exception->getMessage(),
            ])->save();

            throw $exception;
        }
    }
}
