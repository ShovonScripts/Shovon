<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Concerns\HasSkillEvidence;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Certification extends Model
{
    use HasFactory, HasSkillEvidence, LogsActivity, Publishable, SoftDeletes;

    protected $fillable = [
        'profile_id',
        'name',
        'issuer',
        'issued_on',
        'expires_on',
        'credential_url',
        'status',
        'visibility',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'issued_on' => 'date',
            'expires_on' => 'date',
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

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('certification')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
