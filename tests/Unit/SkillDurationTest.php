<?php

use App\Models\Skill;
use Carbon\Carbon;

it('computes human-readable skill duration accurately', function () {
    $now = Carbon::parse('2026-12-24');

    expect(Skill::formatDuration(null, $now))->toBeNull()
        ->and(Skill::formatDuration(Carbon::parse('2026-12-20'), $now))->toBe('Less than 1 month')
        ->and(Skill::formatDuration(Carbon::parse('2026-11-20'), $now))->toBe('1 month')
        ->and(Skill::formatDuration(Carbon::parse('2026-05-20'), $now))->toBe('7 months')
        ->and(Skill::formatDuration(Carbon::parse('2025-10-01'), $now))->toBe('1+ year')
        ->and(Skill::formatDuration(Carbon::parse('2023-01-01'), $now))->toBe('3+ years')
        ->and(Skill::formatDuration(Carbon::parse('2027-01-01'), $now))->toBeNull();
});
