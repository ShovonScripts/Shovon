<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Enums\SkillLevel;
use App\Enums\Visibility;
use App\Models\Concerns\Publishable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Skill extends Model
{
    use HasFactory, LogsActivity, Publishable, SoftDeletes;

    protected $fillable = [
        'skill_category_id',
        'name',
        'slug',
        'level',
        'started_on',
        'description',
        'is_featured',
        'status',
        'visibility',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'level' => SkillLevel::class,
            'started_on' => 'date',
            'is_featured' => 'boolean',
            'status' => PublishStatus::class,
            'visibility' => Visibility::class,
            'published_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<SkillCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }

    /**
     * @return BelongsToMany<Tool, $this>
     */
    public function tools(): BelongsToMany
    {
        return $this->belongsToMany(Tool::class, 'skill_tool')->orderBy('name');
    }

    /**
     * @return HasMany<SkillEvidence, $this>
     */
    public function evidences(): HasMany
    {
        return $this->hasMany(SkillEvidence::class)->orderBy('sort_order')->orderBy('id');
    }

    public function hasPublicEvidence(): bool
    {
        if (! $this->relationLoaded('evidences')) {
            $this->load('evidences.evidenceable');
        }

        return $this->evidences->contains(fn (SkillEvidence $evidence) => $evidence->isPubliclyVisible());
    }

    /**
     * Compute human-readable duration from a start date (docs/09-skills-evidence.md).
     * Whole years ("3+ years"); under 1 year shows months ("6 months").
     */
    public static function formatDuration(?CarbonInterface $startedOn, ?CarbonInterface $asOf = null): ?string
    {
        if (! $startedOn) {
            return null;
        }

        $now = $asOf ?? now();
        if ($startedOn->greaterThan($now)) {
            return null;
        }

        $years = (int) floor($startedOn->diffInYears($now));
        if ($years >= 1) {
            return $years === 1 ? '1+ year' : "{$years}+ years";
        }

        $months = (int) floor($startedOn->diffInMonths($now));
        if ($months <= 0) {
            return 'Less than 1 month';
        }

        return $months === 1 ? '1 month' : "{$months} months";
    }

    public function durationLabel(): ?string
    {
        return static::formatDuration($this->started_on);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('skill')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
