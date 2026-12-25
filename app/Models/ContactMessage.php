<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class ContactMessage extends Model
{
    use HasFactory, Prunable;

    public const STATUSES = ['new', 'read', 'archived', 'spam'];

    protected $fillable = [
        'name',
        'email',
        'company',
        'subject',
        'message',
        'status',
        'ip_hash',
    ];

    /**
     * Prune spam messages older than 30 days (per docs/11-security-privacy.md).
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::query()
            ->where('status', 'spam')
            ->where('created_at', '<=', now()->subDays(30));
    }

    public static function hashIp(?string $ip): ?string
    {
        if (! is_string($ip) || $ip === '') {
            return null;
        }

        return hash_hmac('sha256', $ip, (string) config('app.key'));
    }
}
