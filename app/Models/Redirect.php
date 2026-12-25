<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Redirect extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'from_path',
        'to_path',
        'code',
    ];

    protected function casts(): array
    {
        return [
            'code' => 'integer',
        ];
    }

    public static function normalizePath(string $path): string
    {
        $trimmed = trim($path);
        $withSlash = str_starts_with($trimmed, '/') ? $trimmed : '/'.$trimmed;

        if ($withSlash === '/') {
            return '/';
        }

        return rtrim($withSlash, '/');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('redirect')
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
