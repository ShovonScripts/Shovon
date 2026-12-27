<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Education extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, LogsActivity, Publishable, SoftDeletes;

    protected $table = 'educations';

    protected $fillable = [
        'profile_id',
        'institution',
        'qualification',
        'field',
        'started_on',
        'ended_on',
        'result',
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
            'sort_order' => 'integer',
            'status' => PublishStatus::class,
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
     * Register the square institution logo and wide campus photo media collections.
     */
    public function registerMediaCollections(): void
    {
        $accepted = ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];

        $this->addMediaCollection('logo')
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes($accepted);

        $this->addMediaCollection('campus')
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes($accepted);
    }

    /**
     * Register synchronous WebP conversions sized per collection.
     */
    public function registerMediaConversions(?Media $media = null): void
    {
        $specs = [
            'logo' => [800, 800],
            'campus' => [1400, 1400],
        ];

        $targetCollections = $media && isset($specs[$media->collection_name])
            ? [$media->collection_name]
            : array_keys($specs);

        foreach ($targetCollections as $collection) {
            [$width, $height] = $specs[$collection];
            $this->addMediaConversion('webp')
                ->performOnCollections($collection)
                ->format('webp')
                ->fit(Fit::Max, $width, $height)
                ->nonQueued();
        }
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('education')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
