<?php

namespace App\Models\Concerns;

use App\Models\SkillEvidence;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasSkillEvidence
{
    protected static function bootHasSkillEvidence(): void
    {
        static::deleting(function ($model): void {
            $model->skillEvidences()->delete();
        });
    }

    /**
     * @return MorphMany<SkillEvidence, $this>
     */
    public function skillEvidences(): MorphMany
    {
        return $this->morphMany(SkillEvidence::class, 'evidenceable');
    }
}
