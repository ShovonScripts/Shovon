<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SkillEvidence extends Model
{
    protected $table = 'skill_evidences';

    protected $fillable = [
        'skill_id',
        'evidenceable_type',
        'evidenceable_id',
        'note',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Skill, $this>
     */
    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function evidenceable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isPubliclyVisible(): bool
    {
        $target = $this->evidenceable;

        return $target !== null
            && method_exists($target, 'isPubliclyVisible')
            && $target->isPubliclyVisible();
    }

    public function targetTitle(): string
    {
        $target = $this->evidenceable;

        return match (true) {
            $target instanceof Project => $target->title,
            $target instanceof CreativeWork => $target->title,
            $target instanceof Article => $target->title,
            $target instanceof Experience => "{$target->title} — {$target->organization}",
            $target instanceof Certification => $target->name,
            $target instanceof Achievement => $target->title,
            default => "#{$this->evidenceable_id}",
        };
    }

    public function targetTypeLabel(): string
    {
        return match ($this->evidenceable_type) {
            'project' => 'Project',
            'creative_work' => 'Creative Work',
            'article' => 'Article',
            'experience' => 'Experience',
            'certification' => 'Certification',
            'achievement' => 'Achievement',
            default => ucfirst($this->evidenceable_type),
        };
    }
}
