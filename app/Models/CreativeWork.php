<?php

namespace App\Models;

use App\Enums\PermissionStatus;
use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Concerns\HasSkillEvidence;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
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

class CreativeWork extends Model implements HasMedia
{
    use HasFactory, HasSkillEvidence, InteractsWithMedia, LogsActivity, Publishable, SoftDeletes;

    protected $fillable = [
        'creative_category_id',
        'title',
        'slug',
        'description',
        'video_url',
        'client_name',
        'permission_status',
        'status',
        'visibility',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'sort_order' => 'integer',
            'permission_status' => PermissionStatus::class,
            'status' => PublishStatus::class,
            'visibility' => Visibility::class,
        ];
    }

    /**
     * Scope to works that are published, public, past publish date, AND cleared by permission.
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
     * Convert an allow-listed YouTube or Vimeo URL to a safe privacy-enhanced embed URL.
     * Returns null for any other domain or malformed URL (docs/11).
     */
    public static function resolveEmbedUrl(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $parsed = parse_url(trim($url));
        if (! is_array($parsed) || empty($parsed['host'])) {
            return null;
        }

        $host = strtolower($parsed['host']);
        $path = $parsed['path'] ?? '';

        // YouTube
        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            if (preg_match('#^/embed/([a-zA-Z0-9_-]{6,20})$#', $path, $m)) {
                return "https://www.youtube-nocookie.com/embed/{$m[1]}";
            }
            if (! empty($parsed['query'])) {
                parse_str($parsed['query'], $params);
                if (! empty($params['v']) && preg_match('/^[a-zA-Z0-9_-]{6,20}$/', (string) $params['v'])) {
                    return "https://www.youtube-nocookie.com/embed/{$params['v']}";
                }
            }

            return null;
        }

        if ($host === 'youtu.be') {
            $id = ltrim($path, '/');
            if (preg_match('/^[a-zA-Z0-9_-]{6,20}$/', $id)) {
                return "https://www.youtube-nocookie.com/embed/{$id}";
            }

            return null;
        }

        // Vimeo
        if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)) {
            if (preg_match('#/(?:video/)?(\d{6,15})$#', $path, $m)) {
                return "https://player.vimeo.com/video/{$m[1]}";
            }

            return null;
        }

        return null;
    }

    public function embedUrl(): ?string
    {
        return self::resolveEmbedUrl($this->video_url);
    }

    /**
     * @return BelongsTo<CreativeCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CreativeCategory::class, 'creative_category_id');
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
            ->useLogName('creative_work')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
