<?php

namespace App\Models\Concerns;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use Illuminate\Database\Eloquent\Builder;

trait Publishable
{
    /**
     * Scope query to records that are published, public, and past their publish date.
     * Used for public listings, homepage sections, and sitemaps.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', PublishStatus::Published->value)
            ->where('visibility', Visibility::Public->value)
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Scope query to records reachable by direct URL (public or unlisted).
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePubliclyAccessible(Builder $query): Builder
    {
        return $query
            ->where('status', PublishStatus::Published->value)
            ->whereIn('visibility', [Visibility::Public->value, Visibility::Unlisted->value])
            ->where(function (Builder $q): void {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Determine whether this record is currently visible to public guests.
     */
    public function isPubliclyVisible(): bool
    {
        $status = $this->status instanceof PublishStatus ? $this->status->value : (string) $this->status;
        $visibility = $this->visibility instanceof Visibility ? $this->visibility->value : (string) $this->visibility;

        if ($status !== PublishStatus::Published->value) {
            return false;
        }

        if ($visibility !== Visibility::Public->value) {
            return false;
        }

        return is_null($this->published_at) || $this->published_at->lessThanOrEqualTo(now());
    }
}
