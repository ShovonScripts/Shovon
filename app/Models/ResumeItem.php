<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ResumeItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'resume_variant_id',
        'itemable_type',
        'itemable_id',
        'section',
        'override_text',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<ResumeVariant, $this>
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ResumeVariant::class, 'resume_variant_id');
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function itemable(): MorphTo
    {
        return $this->morphTo();
    }

    public function targetTitle(): string
    {
        $target = $this->itemable;

        if (! $target) {
            return 'Missing item';
        }

        return match (true) {
            $target instanceof Experience => "{$target->title} — {$target->organization}",
            $target instanceof Project => $target->title,
            $target instanceof Skill => $target->name,
            $target instanceof Education => "{$target->qualification} — {$target->institution}",
            $target instanceof Certification => $target->name,
            $target instanceof Achievement => $target->title,
            default => '#'.$target->getKey(),
        };
    }

    public function isPubliclyVisible(): bool
    {
        $target = $this->itemable;

        if (! $target) {
            return false;
        }

        if ($target instanceof Project) {
            return $target->isPubliclyVisible();
        }

        if (method_exists($target, 'isPubliclyVisible')) {
            return (bool) $target->isPubliclyVisible();
        }

        $status = $target->getAttribute('status');
        $visibility = $target->getAttribute('visibility');
        $publishedAt = $target->getAttribute('published_at');

        return $status === PublishStatus::Published
            && $visibility === Visibility::Public
            && (is_null($publishedAt) || $publishedAt->lessThanOrEqualTo(now()));
    }
}
