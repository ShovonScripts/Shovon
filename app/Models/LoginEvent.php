<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginEvent extends Model
{
    use Prunable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'email',
        'succeeded',
        'ip',
        'user_agent',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'succeeded' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Prune login events older than 180 days (docs/11-security-privacy.md).
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<=', now()->subDays(180));
    }
}
