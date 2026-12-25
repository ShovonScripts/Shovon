<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ResumeVersion extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'resume_variant_id',
        'version',
        'label',
        'snapshot',
        'pdf_path',
        'pdf_status',
        'pdf_error',
        'is_public',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'snapshot' => 'array',
            'is_public' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (ResumeVersion $version): void {
            if ($version->isDirty('snapshot')) {
                throw new \LogicException('Resume version snapshots are immutable and cannot be modified.');
            }
        });
    }

    /**
     * @return BelongsTo<ResumeVariant, $this>
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ResumeVariant::class, 'resume_variant_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function downloadFilename(): string
    {
        $variantName = $this->snapshot['variant']['name'] ?? $this->variant?->name ?? 'General';
        $studlyVariant = Str::slug($variantName);
        $formattedVariant = collect(explode('-', $studlyVariant))
            ->filter()
            ->map(fn (string $part) => Str::ucfirst($part))
            ->implode('-');

        if ($formattedVariant === '') {
            $formattedVariant = 'General';
        }

        return "Johirul-Islam-Shovon-{$formattedVariant}-Resume.pdf";
    }

    public function hasProfileChangedSince(): bool
    {
        if (! $this->created_at) {
            return false;
        }

        $variant = $this->relationLoaded('variant') ? $this->variant : $this->variant()->with('profile', 'items.itemable')->first();
        if (! $variant) {
            return false;
        }

        if ($variant->updated_at && $variant->updated_at->greaterThan($this->created_at)) {
            return true;
        }

        if ($variant->profile?->updated_at && $variant->profile->updated_at->greaterThan($this->created_at)) {
            return true;
        }

        if ($variant->relationLoaded('items')) {
            foreach ($variant->items as $item) {
                $targetUpdatedAt = $item->itemable?->getAttribute('updated_at');
                if ($targetUpdatedAt && $targetUpdatedAt->greaterThan($this->created_at)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('resume_version')
            ->logOnly(['version', 'label', 'pdf_status', 'is_public'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
