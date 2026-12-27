<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Concerns\HasRevisions;
use App\Models\Concerns\HasSkillEvidence;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Article extends Model
{
    use HasFactory, HasRevisions, HasSkillEvidence, LogsActivity, Publishable, SoftDeletes;

    /**
     * @var array<string, string>
     */
    public const TYPES = [
        'article' => 'Article',
        'blog' => 'Blog post',
        'research' => 'Research note',
        'note' => 'Note',
        'doc' => 'Documentation',
    ];

    protected $fillable = [
        'article_category_id',
        'type',
        'title',
        'slug',
        'excerpt',
        'body_markdown',
        'status',
        'visibility',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'status' => PublishStatus::class,
            'visibility' => Visibility::class,
        ];
    }

    /**
     * @return BelongsTo<ArticleCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    /**
     * Safely render arbitrary Markdown with raw HTML stripped and unsafe links blocked (docs/11).
     */
    public static function renderMarkdown(string $markdown): string
    {
        return Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    /**
     * Safely render Markdown with raw HTML stripped and unsafe links blocked (docs/11).
     */
    public function renderedBody(): string
    {
        return static::renderMarkdown((string) ($this->body_markdown ?? ''));
    }

    /**
     * Estimate reading time in minutes from plain-text word count.
     */
    public function readingMinutes(): int
    {
        $words = str_word_count(strip_tags($this->renderedBody()));

        return max(1, (int) ceil($words / 200));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('article')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
