<?php

namespace App\Enums;

enum SkillLevel: int
{
    case WorkingKnowledge = 1;
    case Intermediate = 2;
    case Advanced = 3;
    case Expert = 4;

    public function label(): string
    {
        return match ($this) {
            self::WorkingKnowledge => 'Working knowledge',
            self::Intermediate => 'Intermediate',
            self::Advanced => 'Advanced',
            self::Expert => 'Expert',
        };
    }

    public function definition(): string
    {
        return match ($this) {
            self::WorkingKnowledge => 'Can complete defined tasks with references',
            self::Intermediate => 'Delivers ordinary work independently',
            self::Advanced => 'Handles complex work and design choices',
            self::Expert => 'Deep, proven over years; others rely on the judgement',
        };
    }

    /**
     * @return array<int, array{value: int, label: string, definition: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $level) => [
                'value' => $level->value,
                'label' => $level->label(),
                'definition' => $level->definition(),
            ],
            self::cases()
        );
    }
}
