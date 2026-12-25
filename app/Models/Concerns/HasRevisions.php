<?php

namespace App\Models\Concerns;

use App\Models\Revision;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

trait HasRevisions
{
    public static function bootHasRevisions(): void
    {
        static::updating(function (Model $model): void {
            $fillable = array_flip($model->getFillable());
            $previous = array_intersect_key($model->getOriginal(), $fillable);

            if (empty($previous)) {
                return;
            }

            $model->revisions()->create([
                'user_id' => Auth::id(),
                'data' => $previous,
            ]);
        });
    }

    /**
     * @return MorphMany<Revision, $this>
     */
    public function revisions(): MorphMany
    {
        return $this->morphMany(Revision::class, 'revisionable')->latest('id');
    }
}
