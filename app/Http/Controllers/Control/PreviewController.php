<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use Illuminate\Contracts\View\View;

class PreviewController extends Controller
{
    public function __invoke(string $type, int $id): View
    {
        $payload = match ($type) {
            'experience' => $this->experience($id),
            'education' => $this->education($id),
            'certification' => $this->certification($id),
            'achievement' => $this->achievement($id),
            default => abort(404),
        };

        return view('public.preview', $payload);
    }

    /**
     * @return array<string, mixed>
     */
    private function experience(int $id): array
    {
        $item = Experience::query()->with('responsibilities')->findOrFail($id);

        return [
            'eyebrow' => 'Experience Preview',
            'title' => $item->title,
            'subtitle' => $item->organization,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value}",
            'meta' => trim(($item->started_on?->format('M Y') ?? '').' — '.($item->ended_on?->format('M Y') ?? 'Current')),
            'location' => $item->location,
            'body' => $item->summary,
            'bullets' => $item->responsibilities->pluck('body')->all(),
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function education(int $id): array
    {
        $item = Education::query()->findOrFail($id);

        return [
            'eyebrow' => 'Education Preview',
            'title' => $item->qualification,
            'subtitle' => $item->institution,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value}",
            'meta' => trim(($item->started_on?->format('Y') ?? '').' — '.($item->ended_on?->format('Y') ?? '')),
            'location' => $item->field,
            'body' => $item->result ? "Result: {$item->result}" : null,
            'bullets' => [],
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function certification(int $id): array
    {
        $item = Certification::query()->findOrFail($id);

        return [
            'eyebrow' => 'Certification Preview',
            'title' => $item->name,
            'subtitle' => $item->issuer,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value}",
            'meta' => $item->issued_on?->format('M Y'),
            'location' => null,
            'body' => $item->credential_url,
            'bullets' => [],
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function achievement(int $id): array
    {
        $item = Achievement::query()->findOrFail($id);

        return [
            'eyebrow' => 'Achievement Preview',
            'title' => $item->title,
            'subtitle' => $item->awarded_by,
            'statusLabel' => "{$item->status->value} / {$item->visibility->value}",
            'meta' => $item->achieved_on?->format('M Y'),
            'location' => null,
            'body' => $item->description,
            'bullets' => [],
            'isPublic' => $item->isPubliclyVisible(),
        ];
    }
}
