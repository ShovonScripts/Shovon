<?php

namespace App\ViewModels;

use App\Models\Achievement;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Profile;
use App\Support\MediaHelper;
use Illuminate\Support\Collection;

class AboutViewModel
{
    /**
     * @param  Collection<int, Education>  $educations
     * @param  Collection<int, Certification>  $certifications
     * @param  Collection<int, Achievement>  $achievements
     * @return array<string, mixed>
     */
    public static function build(
        ?Profile $profile,
        Collection $educations,
        Collection $certifications,
        Collection $achievements,
    ): array {
        return [
            'profile' => ProfileViewModel::fromModel($profile),
            'educations' => $educations->map(function (Education $edu): array {
                $start = $edu->started_on?->format('Y') ?? '';
                $end = $edu->ended_on?->format('Y') ?? '';
                $period = trim("{$start} — {$end}", ' —');
                $logo = $edu->relationLoaded('media') ? $edu->getFirstMedia('logo') : null;
                $campus = $edu->relationLoaded('media') ? $edu->getFirstMedia('campus') : null;

                return [
                    'institution' => $edu->institution,
                    'qualification' => $edu->qualification,
                    'field' => $edu->field,
                    'period' => $period !== '' ? $period : '—',
                    'result' => $edu->result,
                    'logo' => $logo ? MediaHelper::imagePayload($logo, "{$edu->institution} logo", 512, 512) : null,
                    'campus' => $campus ? MediaHelper::imagePayload($campus, "{$edu->institution} campus", 1200, 750) : null,
                ];
            })->values()->all(),
            'certifications' => $certifications->map(fn (Certification $cert): array => [
                'name' => $cert->name,
                'issuer' => $cert->issuer,
                'issued_on' => $cert->issued_on?->format('M Y'),
                'expires_on' => $cert->expires_on?->format('M Y'),
                'credential_url' => $cert->credential_url,
            ])->values()->all(),
            'achievements' => $achievements->map(fn (Achievement $ach): array => [
                'title' => $ach->title,
                'awarded_by' => $ach->awarded_by,
                'achieved_on' => $ach->achieved_on?->format('M Y'),
                'description' => $ach->description,
            ])->values()->all(),
        ];
    }
}
