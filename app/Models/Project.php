<?php

namespace App\Models;

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Concerns\HasRevisions;
use App\Models\Concerns\HasSkillEvidence;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Project extends Model implements HasMedia
{
    use HasFactory, HasRevisions, HasSkillEvidence, InteractsWithMedia, LogsActivity, Publishable, SoftDeletes;

    protected $fillable = [
        'profile_id',
        'project_category_id',
        'experience_id',
        'title',
        'slug',
        'outcome_line',
        'role',
        'problem',
        'constraints',
        'approach',
        'contribution',
        'result',
        'retrospective',
        'started_on',
        'ended_on',
        'state',
        'live_url',
        'repo_url',
        'permission_status',
        'is_featured',
        'status',
        'visibility',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'started_on' => 'date',
            'ended_on' => 'date',
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'permission_status' => PermissionStatus::class,
            'status' => PublishStatus::class,
            'visibility' => Visibility::class,
        ];
    }

    /**
     * Scope query to projects that are published, public, past publish date, AND cleared by permission.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', PublishStatus::Published->value)
            ->where('visibility', Visibility::Public->value)
            ->whereIn('permission_status', [PermissionStatus::NotRequired->value, PermissionStatus::Granted->value])
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Scope query to projects reachable by direct URL (public or unlisted) AND cleared by permission.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePubliclyAccessible(Builder $query): Builder
    {
        return $query
            ->where('status', PublishStatus::Published->value)
            ->whereIn('visibility', [Visibility::Public->value, Visibility::Unlisted->value])
            ->whereIn('permission_status', [PermissionStatus::NotRequired->value, PermissionStatus::Granted->value])
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function isPubliclyVisible(): bool
    {
        if (! $this->permission_status?->allowsPublishing()) {
            return false;
        }

        return $this->status === PublishStatus::Published
            && $this->visibility === Visibility::Public
            && (is_null($this->published_at) || $this->published_at->lessThanOrEqualTo(now()));
    }

    /**
     * @return BelongsTo<Profile, $this>
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    /**
     * @return BelongsTo<ProjectCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    /**
     * @return BelongsTo<Experience, $this>
     */
    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }

    /**
     * @return BelongsToMany<Tool, $this>
     */
    public function tools(): BelongsToMany
    {
        return $this->belongsToMany(Tool::class, 'project_tool')->orderBy('name');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery')
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')
            ->performOnCollections('gallery')
            ->format('webp')
            ->fit(Fit::Max, 1400, 1400)
            ->nonQueued();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('project')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
