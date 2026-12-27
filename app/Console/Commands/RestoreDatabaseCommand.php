<?php

namespace App\Console\Commands;

use App\Support\PhpDatabaseBackup;
use Illuminate\Console\Command;
use Throwable;

class RestoreDatabaseCommand extends Command
{
    protected $signature = 'shovon:restore-db
        {path=database/backups/shovon-latest.sql : Relative or absolute path to the .sql backup file}
        {--force : Overwrite current database tables without interactive confirmation}';

    protected $description = 'Restore a portable .sql backup into the configured database (no mysql CLI needed)';

    public function handle(PhpDatabaseBackup $backup): int
    {
        $rawPath = (string) $this->argument('path');
        $resolvedPath = str_starts_with($rawPath, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:[\\\\\/]/', $rawPath)
            ? $rawPath
            : base_path($rawPath);

        if (! is_file($resolvedPath)) {
            $this->error("SQL backup file not found: {$resolvedPath}");

            return self::FAILURE;
        }

        if (! $this->option('force') && ! $this->confirm("Restore database from {$rawPath}? This will replace existing tables.")) {
            $this->warn('Restore cancelled.');

            return self::FAILURE;
        }

        try {
            $result = $backup->importSqlFile($resolvedPath);
            $this->info("Database restored from {$rawPath} ({$result['statements']} SQL statements executed).");

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Restore failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
