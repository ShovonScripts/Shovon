<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PDO;
use RuntimeException;
use ZipArchive;

class PhpDatabaseBackup
{
    /**
     * Dump the configured database connection in pure PHP (no mysqldump or proc_open required),
     * write an optionally encrypted zip archive onto the configured backup disk, and return metadata.
     *
     * @return array{disk: string, path: string, tables: int, rows: int, encrypted: bool}
     */
    public function dumpToZip(?string $disk = null): array
    {
        $disk ??= (string) (config('backup.backup.destination.disks')[0] ?? 'local');
        $connectionName = (string) config('database.default');
        $connection = DB::connection($connectionName);
        $pdo = $connection->getPdo();
        $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

        [$sql, $tableCount, $rowCount] = $this->buildSqlDump($pdo, $driver);

        $appName = preg_replace('/[^a-zA-Z0-9_-]/', '-', (string) config('backup.backup.name', 'shovon')) ?: 'shovon';
        $filename = $appName.'/db-'.now()->format('Y-m-d-H-i-s').'.zip';
        $tempZip = tempnam(sys_get_temp_dir(), 'shovon-bkp-');
        if ($tempZip === false) {
            throw new RuntimeException('Unable to allocate temporary backup archive.');
        }

        $zip = new ZipArchive;
        if ($zip->open($tempZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tempZip);
            throw new RuntimeException('Unable to open temporary zip archive.');
        }

        $zip->addFromString('database.sql', $sql);

        $password = config('backup.backup.password');
        $encrypted = false;
        if (is_string($password) && $password !== '' && defined('ZipArchive::EM_AES_256')) {
            $zip->setPassword($password);
            $encrypted = $zip->setEncryptionName('database.sql', ZipArchive::EM_AES_256, $password);
        }

        $zip->close();

        $contents = file_get_contents($tempZip);
        @unlink($tempZip);

        if ($contents === false) {
            throw new RuntimeException('Failed reading generated backup archive.');
        }

        Storage::disk($disk)->put($filename, $contents);

        return [
            'disk' => $disk,
            'path' => $filename,
            'tables' => $tableCount,
            'rows' => $rowCount,
            'encrypted' => $encrypted,
        ];
    }

    /**
     * Extract and non-destructively verify a backup archive (including an isolated SQLite restore test when SQLite-compatible).
     *
     * @return array{tables_found: int, statements: int, restore_checked: bool}
     */
    public function verifyArchive(string $disk, string $path): array
    {
        $raw = Storage::disk($disk)->get($path);
        if (! is_string($raw) || $raw === '') {
            throw new RuntimeException("Backup archive {$path} on disk {$disk} is empty or missing.");
        }

        $tempZip = tempnam(sys_get_temp_dir(), 'shovon-vfy-');
        if ($tempZip === false) {
            throw new RuntimeException('Unable to allocate temporary file for archive verification.');
        }

        file_put_contents($tempZip, $raw);

        $zip = new ZipArchive;
        if ($zip->open($tempZip) !== true) {
            @unlink($tempZip);
            throw new RuntimeException('Backup archive is corrupted or unreadable.');
        }

        $password = config('backup.backup.password');
        if (is_string($password) && $password !== '') {
            $zip->setPassword($password);
        }

        $sql = $zip->getFromName('database.sql');
        $zip->close();
        @unlink($tempZip);

        if (! is_string($sql) || trim($sql) === '') {
            throw new RuntimeException('Archive does not contain a readable database.sql dump.');
        }

        preg_match_all('/^CREATE TABLE\s+/mi', $sql, $matches);
        $tablesFound = count($matches[0]);
        if ($tablesFound === 0) {
            throw new RuntimeException('SQL dump contains zero CREATE TABLE statements.');
        }

        $statements = array_values(array_filter(
            array_map('trim', explode(";\n", $sql)),
            fn (string $stmt) => $stmt !== '' && ! str_starts_with($stmt, '--')
        ));

        $restoreChecked = false;
        if (str_contains($sql, '-- Driver: sqlite') && extension_loaded('pdo_sqlite')) {
            $testPdo = new PDO('sqlite::memory:');
            $testPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $testPdo->exec($sql);
            $restoredTables = (int) $testPdo
                ->query("SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'")
                ->fetchColumn();

            if ($restoredTables < $tablesFound) {
                throw new RuntimeException("Isolated SQLite restore created {$restoredTables} of {$tablesFound} tables.");
            }
            $restoreChecked = true;
        }

        return [
            'tables_found' => $tablesFound,
            'statements' => count($statements),
            'restore_checked' => $restoreChecked,
        ];
    }

    /**
     * @return array{0: string, 1: int, 2: int}
     */
    private function buildSqlDump(PDO $pdo, string $driver): array
    {
        $lines = [
            "-- SHOVON PHP Database Backup\n",
            '-- Generated: '.now()->toAtomString()."\n",
            "-- Driver: {$driver}\n\n",
        ];

        if ($driver === 'mysql') {
            $lines[] = "SET FOREIGN_KEY_CHECKS=0;\n\n";
        } else {
            $lines[] = "PRAGMA foreign_keys=OFF;\n\n";
        }

        $tables = $this->listTables($pdo, $driver);
        $rowCount = 0;

        foreach ($tables as $table) {
            $createSql = $this->tableCreateSql($pdo, $driver, $table);
            if ($createSql === null) {
                continue;
            }

            $lines[] = "-- Table: {$table}\n";
            $lines[] = 'DROP TABLE IF EXISTS '.$this->quoteIdentifier($table, $driver).";\n";
            $lines[] = rtrim($createSql, ';').";\n\n";

            $stmt = $pdo->query('SELECT * FROM '.$this->quoteIdentifier($table, $driver));
            if ($stmt === false) {
                continue;
            }

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $rowCount++;
                $cols = array_map(fn (string $col) => $this->quoteIdentifier($col, $driver), array_keys($row));
                $vals = array_map(fn ($val) => $this->quoteValue($pdo, $val), array_values($row));

                $lines[] = sprintf(
                    "INSERT INTO %s (%s) VALUES (%s);\n",
                    $this->quoteIdentifier($table, $driver),
                    implode(', ', $cols),
                    implode(', ', $vals),
                );
            }

            $lines[] = "\n";
        }

        if ($driver === 'mysql') {
            $lines[] = "SET FOREIGN_KEY_CHECKS=1;\n";
        } else {
            $lines[] = "PRAGMA foreign_keys=ON;\n";
        }

        return [implode('', $lines), count($tables), $rowCount];
    }

    /**
     * @return array<int, string>
     */
    private function listTables(PDO $pdo, string $driver): array
    {
        if ($driver === 'sqlite') {
            $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name");

            return $stmt ? $stmt->fetchAll(PDO::FETCH_COLUMN) : [];
        }

        $stmt = $pdo->query('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
        if (! $stmt) {
            return [];
        }

        $tables = [];
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = (string) $row[0];
        }
        sort($tables);

        return $tables;
    }

    private function tableCreateSql(PDO $pdo, string $driver, string $table): ?string
    {
        if ($driver === 'sqlite') {
            $stmt = $pdo->prepare("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ?");
            $stmt->execute([$table]);
            $sql = $stmt->fetchColumn();

            return is_string($sql) ? $sql : null;
        }

        $stmt = $pdo->query('SHOW CREATE TABLE '.$this->quoteIdentifier($table, $driver));
        $row = $stmt ? $stmt->fetch(PDO::FETCH_NUM) : false;

        return is_array($row) && isset($row[1]) ? (string) $row[1] : null;
    }

    private function quoteIdentifier(string $name, string $driver): string
    {
        $escaped = str_replace(['`', '"'], '', $name);

        return $driver === 'sqlite' ? "\"{$escaped}\"" : "`{$escaped}`";
    }

    private function quoteValue(PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        $quoted = $pdo->quote((string) $value);

        return $quoted !== false ? $quoted : "'".str_replace("'", "''", (string) $value)."'";
    }
}
