<?php

namespace App\Listeners;

use App\Models\SiteSetting;
use App\Support\TelegramNotifier;
use Spatie\Backup\Events\BackupHasFailed;
use Spatie\Backup\Events\BackupWasSuccessful;

class RecordBackupStatus
{
    public function handleSuccess(BackupWasSuccessful $event): void
    {
        $disk = $event->backupDestination->diskName();

        SiteSetting::setValue('last_backup', [
            'status' => 'ok',
            'disk' => $disk,
            'ran_at' => now()->toAtomString(),
            'message' => "Backup succeeded on {$disk}",
        ]);

        activity('backup')->log("Backup succeeded on {$disk}");

        app(TelegramNotifier::class)->sendBackupStatus(true, $disk, "Backup succeeded on {$disk}");
    }

    public function handleFailure(BackupHasFailed $event): void
    {
        $message = $event->exception->getMessage();

        SiteSetting::setValue('last_backup', [
            'status' => 'failed',
            'disk' => $event->backupDestination?->diskName(),
            'ran_at' => now()->toAtomString(),
            'message' => $message,
        ]);

        activity('backup')->log("Backup failed: {$message}");

        app(TelegramNotifier::class)->sendBackupStatus(false, $event->backupDestination?->diskName(), $message);
    }
}
