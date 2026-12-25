<?php

namespace App\Models;

use App\Enums\Visibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ResumeVariant extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * @var array<string, string>
     */
    public const SECTIONS = [
        'skills' => 'Skills',
        'experience' => 'Experience',
        'projects' => 'Projects',
        'education' => 'Education',
        'certifications' => 'Certifications',
        'achievements' => 'Achievements',
    ];

    /**
     * @var array<string, string>
     */
    public const SECTION_TO_MORPH = [
        'skills' => 'skill',
        'experience' => 'experience',
        'projects' => 'project',
        'education' => 'education',
        'certifications' => 'certification',
        'achievements' => 'achievement',
    ];

    /**
     * @var array<string, string>
     */
    public const TEMPLATES = [
        'ats-classic' => 'ATS Classic (Single Column, A4)',
    ];

    protected $fillable = [
        'profile_id',
        'name',
        'slug',
        'headline',
        'summary',
        'visibility',
        'template',
    ];

    protected function casts(): array
    {
        return [
            'visibility' => Visibility::class,
        ];
    }

    /**
     * @return BelongsTo<Profile, $this>
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    /**
     * @return HasMany<ResumeItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ResumeItem::class)
            ->orderBy('section')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasMany<ResumeVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(ResumeVersion::class)->orderByDesc('id');
    }

    public function nextVersionNumber(): string
    {
        $latest = $this->versions()->value('version');
        if (! is_string($latest) || ! preg_match('/^(\d+)\.(\d+)$/', $latest, $matches)) {
            return '1.0';
        }

        $major = (int) $matches[1];
        $minor = (int) $matches[2] + 1;

        return "{$major}.{$minor}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('resume_variant')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
