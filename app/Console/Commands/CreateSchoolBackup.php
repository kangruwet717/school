<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use ZipArchive;

class CreateSchoolBackup extends Command
{
    protected $signature = 'school:backup {--only-db : Backup database only}';

    protected $description = 'Create a zip backup of the database and public uploads.';

    public function handle(): int
    {
        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $timestamp = now()->format('Ymd_His');
        $sqlPath = "{$backupDir}/database_{$timestamp}.sql";
        $zipPath = "{$backupDir}/school_backup_{$timestamp}.zip";

        File::put($sqlPath, $this->databaseDump());

        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            $this->error('Tidak bisa membuat file backup.');

            return self::FAILURE;
        }

        $zip->addFile($sqlPath, 'database.sql');

        if (! $this->option('only-db')) {
            $this->addDirectoryToZip($zip, storage_path('app/public'), 'uploads');
        }

        $zip->close();
        File::delete($sqlPath);
        $this->pruneOldBackups();

        $this->info("Backup berhasil dibuat: {$zipPath}");

        return self::SUCCESS;
    }

    private function databaseDump(): string
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $tables = $driver === 'sqlite'
            ? collect($connection->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"))->pluck('name')
            : collect($connection->select('SHOW TABLES'))->map(fn ($row) => array_values((array) $row)[0]);

        $dump = "-- School website database backup\n";
        $dump .= '-- Generated at ' . now()->toDateTimeString() . "\n\n";

        foreach ($tables as $table) {
            $rows = $connection->table($table)->get();
            $dump .= "-- Data for table {$table}\n";

            foreach ($rows as $row) {
                $values = collect((array) $row)
                    ->map(fn ($value) => $value === null ? 'NULL' : $connection->getPdo()->quote((string) $value))
                    ->implode(', ');

                $columns = collect(array_keys((array) $row))
                    ->map(fn ($column) => "`{$column}`")
                    ->implode(', ');

                $dump .= "INSERT INTO `{$table}` ({$columns}) VALUES ({$values});\n";
            }

            $dump .= "\n";
        }

        return $dump;
    }

    private function addDirectoryToZip(ZipArchive $zip, string $directory, string $prefix): void
    {
        if (! File::isDirectory($directory)) {
            return;
        }

        foreach (File::allFiles($directory) as $file) {
            $zip->addFile($file->getPathname(), $prefix . '/' . $file->getRelativePathname());
        }
    }

    private function pruneOldBackups(): void
    {
        $days = (int) config('backup.retention_days', env('BACKUP_RETENTION_DAYS', 14));
        $threshold = now()->subDays($days)->getTimestamp();

        foreach (File::glob(storage_path('app/backups/school_backup_*.zip')) ?: [] as $backup) {
            if (File::lastModified($backup) < $threshold) {
                File::delete($backup);
            }
        }
    }
}
