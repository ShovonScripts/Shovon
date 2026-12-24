<?php

namespace App\Models\Concerns;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use Illuminate\Database\Eloquent\Builder;

trait Publishable
{
    /**
     * Scope query to records that are published, public, and past their publish date.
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
}
