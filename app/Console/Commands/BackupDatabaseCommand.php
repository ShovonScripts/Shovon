<?php

namespace App\Console\Commands;

use App\Models\SiteSetting;
use App\Support\PhpDatabaseBackup;
use Illuminate\Console\Command;
use Throwable;

class BackupDatabaseCommand extends Command
{
    protected $signature = 'shovon:backup-db
        {--disk= : Filesystem disk to store the backup zip on}
        {--sql= : Write a portable plain .sql file (omitting session/cache/job rows) to the given path}
        {--verify : Verify archive integrity and perform a non-destructive restore check}';

    protected $description = 'Create a pure-PHP SQL database backup zip or portable .sql file and optionally verify restoration';

    public function handle(PhpDatabaseBackup $backup): int
    {
        $sqlOption = $this->option('sql');
        if (is_string($sqlOption) && trim($sqlOption) !== '') {
            try {
                $targetPath = str_starts_with($sqlOption, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:[\\\\\/]/', $sqlOption)
                    ? $sqlOption
                    : base_path($sqlOption);

                $result = $backup->dumpPortableSql($targetPath);
                $this->info("Portable SQL backup written: {$result['path']} ({$result['tables']} tables, {$result['rows']} rows).");

                return self::SUCCESS;
            } catch (Throwable $e) {
                $this->error('Portable SQL backup failed: '.$e->getMessage());

                return self::FAILURE;
            }
        }

        $disk = $this->option('disk') ? (string) $this->option('disk') : null;

        try {
            $result = $backup->dumpToZip($disk);
            $this->info("Database backup created: {$result['disk']}:{$result['path']} ({$result['tables']} tables, {$result['rows']} rows).");

            $statusMessage = "PHP backup OK on {$result['disk']} ({$result['tables']} tables, {$result['rows']} rows)";

            if ($this->option('verify')) {
                $check = $backup->verifyArchive($result['disk'], $result['path']);
                $restoreNote = $check['restore_checked'] ? 'isolated SQLite restore passed' : 'SQL structure verified';
                $this->info("Verification passed: {$check['tables_found']} tables, {$check['statements']} SQL statements ({$restoreNote}).");
                $statusMessage .= " · {$restoreNote}";
            }

            SiteSetting::setValue('last_backup', [
                'status' => 'ok',
                'disk' => $result['disk'],
                'path' => $result['path'],
                'ran_at' => now()->toAtomString(),
                'message' => $statusMessage,
            ]);

            activity('backup')->log($statusMessage);

            return self::SUCCESS;
        } catch (Throwable $e) {
            SiteSetting::setValue('last_backup', [
                'status' => 'failed',
                'disk' => $disk,
                'ran_at' => now()->toAtomString(),
                'message' => $e->getMessage(),
            ]);

            activity('backup')->log('PHP backup failed: '.$e->getMessage());
            $this->error('Backup failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
