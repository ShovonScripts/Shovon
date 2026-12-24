<?php

namespace App\Enums;

enum PermissionStatus: string
{
    case NotRequired = 'not_required';
    case Pending = 'pending';
    case Granted = 'granted';
    case Denied = 'denied';

    public function allowsPublishing(): bool
    {
        return in_array($this, [self::NotRequired, self::Granted], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::NotRequired => 'Not required',
            self::Pending => 'Pending',
            self::Granted => 'Granted',
            self::Denied => 'Denied',
        };
    }

    /**
     * @return array<int, array{value: string, label: string, allows_publishing: bool}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $status) => [
                'value' => $status->value,
                'label' => $status->label(),
                'allows_publishing' => $status->allowsPublishing(),
            ],
            self::cases()
        );
    }
}
