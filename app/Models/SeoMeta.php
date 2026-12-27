<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SeoMeta extends Model
{
    use HasFactory, LogsActivity;

    /**
     * @var array<string, string>
     */
    public const PAGE_KEYS = [
        'home' => 'Homepage',
        'about' => 'About',
        'expertise' => 'Expertise',
        'experience' => 'Experience',
        'projects' => 'Projects',
        'resume' => 'Resume',
        'contact' => 'Contact',
        'creative' => 'Creative Works',
        'insights' => 'Insights',
        'now' => 'Now',
    ];

    protected $fillable = [
        'page_key',
        'seoable_type',
        'seoable_id',
        'title',
        'description',
        'canonical_url',
        'noindex',
    ];

    protected function casts(): array
    {
        return [
            'noindex' => 'boolean',
        ];
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('seo_meta')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
