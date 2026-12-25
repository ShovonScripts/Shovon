<?php

namespace App\Models;

use App\Enums\Visibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Document extends Model
{
    use HasFactory, LogsActivity;

    /**
     * @var array<string, string>
     */
    public const TYPES = [
        'certificate' => 'Certificate',
        'cv' => 'CV / Resume',
        'letter' => 'Reference / Letter',
        'other' => 'Other',
    ];

    protected $fillable = [
        'profile_id',
        'title',
        'type',
        'visibility',
        'file_path',
        'original_name',
        'mime_type',
        'size_bytes',
    ];

    protected function casts(): array
    {
        return [
            'visibility' => Visibility::class,
            'size_bytes' => 'integer',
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
            ->useLogName('document')
            ->logOnly(['title', 'type', 'visibility', 'original_name'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
