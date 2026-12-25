<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    /**
     * @param  array<string, mixed>  $default
     * @return array<string, mixed>
     */
    public static function getValue(string $key, array $default = []): array
    {
        $record = static::query()->where('key', $key)->first();

        return is_array($record?->value) ? $record->value : $default;
    }

    /**
     * @param  array<string, mixed>  $value
     */
    public static function setValue(string $key, array $value): static
    {
        /** @var static */
        return static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
