<?php

namespace App\Services;

use App\Models\Anggota;
use App\Models\Dokumen;
use App\Models\Kegiatan;
use App\Models\Kesehatan;
use App\Models\StrukturOrganisasi;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class BackupService
{
    /**
     * Directory path where backup files are stored.
     */
    public static function getBackupDir(): string
    {
        $dir = storage_path('app/backups');
        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        return $dir;
    }

    /**
     * Get list of existing backups in storage/app/backups/
     */
    public function getBackupsList(): array
    {
        $dir = self::getBackupDir();
        $files = File::files($dir);
        $backups = [];

        foreach ($files as $file) {
            $name = $file->getFilename();
            $extension = strtolower($file->getExtension());

            if (! in_array($extension, ['sql', 'zip'])) {
                continue;
            }

            $sizeInBytes = $file->getSize();
            $formattedSize = $this->formatBytes($sizeInBytes);
            $createdAt = date('Y-m-d H:i:s', $file->getMTime());

            $type = 'Database (.sql)';
            if ($extension === 'zip') {
                $type = str_contains($name, 'auto-snapshot') ? 'Auto Snapshot (.zip)' : 'Full Archive (.zip)';
            } elseif (str_contains($name, 'auto-snapshot')) {
                $type = 'Auto Snapshot (.sql)';
            }

            $backups[] = [
                'filename' => $name,
                'path' => $file->getPathname(),
                'size' => $formattedSize,
                'size_bytes' => $sizeInBytes,
                'type' => $type,
                'created_at' => $createdAt,
                'timestamp' => $file->getMTime(),
            ];
        }

        // Sort descending by creation timestamp
        usort($backups, function ($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        return $backups;
    }

    /**
     * Export database to a .sql dump file.
     */
    public function createDatabaseBackup(?string $customFilename = null): string
    {
        $filename = $customFilename ?? 'backup-db-'.date('Y-m-d_H-i-s').'.sql';
        $filePath = self::getBackupDir().DIRECTORY_SEPARATOR.$filename;

        $sqlContent = $this->generateSqlDump();
        File::put($filePath, $sqlContent);

        return $filename;
    }

    /**
     * Create full system backup (.zip containing database.sql and storage files).
     */
    public function createFullBackup(?string $customFilename = null): string
    {
        $filename = $customFilename ?? 'backup-full-'.date('Y-m-d_H-i-s').'.zip';
        $zipPath = self::getBackupDir().DIRECTORY_SEPARATOR.$filename;

        // Generate temporary database dump
        $tempSqlFile = self::getBackupDir().DIRECTORY_SEPARATOR.'temp_db_'.time().'.sql';
        $sqlContent = $this->generateSqlDump();
        File::put($tempSqlFile, $sqlContent);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            File::delete($tempSqlFile);
            throw new Exception('Gagal membuat file ZIP backup di server.');
        }

        // Add database.sql to ZIP
        $zip->addFile($tempSqlFile, 'database.sql');

        // Add storage/app/public files to ZIP
        $publicStorageDir = storage_path('app/public');
        if (File::exists($publicStorageDir)) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($publicStorageDir, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {
                if (! $file->isDir()) {
                    $filename = $file->getFilename();
                    // Skip git ignore / system metadata files
                    if (in_array($filename, ['.gitignore', '.gitkeep', '.DS_Store', 'Thumbs.db'])) {
                        continue;
                    }

                    $filePath = $file->getRealPath();
                    $relativePath = 'storage/'.substr($filePath, strlen($publicStorageDir) + 1);
                    $zip->addFile($filePath, $relativePath);
                }
            }
        }

        $zip->close();
        File::delete($tempSqlFile);

        return $filename;
    }

    /**
     * Restore database and files with Auto-Snapshot safety feature and return ONLY recovered data summary.
     */
    public function restoreBackup(string $filePath): array
    {
        if (! File::exists($filePath)) {
            throw new Exception('File backup tidak ditemukan.');
        }

        // Capture active IDs BEFORE restore
        $activeAnggotaBefore = Anggota::pluck('id')->toArray();
        $activeDokumenBefore = Dokumen::pluck('id')->toArray();
        $activeKegiatanBefore = Kegiatan::pluck('id')->toArray();
        $activeUserBefore = User::pluck('id')->toArray();
        $activeKesehatanBefore = Kesehatan::pluck('id')->toArray();
        $activeStrukturBefore = StrukturOrganisasi::pluck('id')->toArray();

        // 1. AUTO-SNAPSHOT: Automatically create a safety backup before restoring
        $snapshotName = $this->createFullBackup('auto-snapshot-before-restore-'.date('Y-m-d_H-i-s').'.zip');

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if ($extension === 'sql') {
            $this->restoreSqlFile($filePath);
        } elseif ($extension === 'zip') {
            $this->restoreZipFile($filePath);
        } else {
            throw new Exception('Format file tidak didukung. Harap unggah file .sql atau .zip.');
        }

        // 2. Identify ONLY items that were NOT active before restore (were in trash OR permanently deleted) and are now active after restore!
        $recoveredAnggota = [];
        foreach (Anggota::all() as $item) {
            if (! in_array($item->id, $activeAnggotaBefore)) {
                $recoveredAnggota[] = "{$item->nama} (NIS: {$item->nis})";
            }
        }

        $recoveredDokumen = [];
        foreach (Dokumen::all() as $item) {
            if (! in_array($item->id, $activeDokumenBefore)) {
                $recoveredDokumen[] = "{$item->judul_dokumen} ({$item->kategori})";
            }
        }

        $recoveredKegiatan = [];
        foreach (Kegiatan::all() as $item) {
            if (! in_array($item->id, $activeKegiatanBefore)) {
                $recoveredKegiatan[] = $item->nama_kegiatan;
            }
        }

        $recoveredUsers = [];
        foreach (User::all() as $item) {
            if (! in_array($item->id, $activeUserBefore)) {
                $recoveredUsers[] = "{$item->name} ({$item->email})";
            }
        }

        $recoveredKesehatan = [];
        foreach (Kesehatan::with('anggota')->get() as $item) {
            if (! in_array($item->id, $activeKesehatanBefore)) {
                $recoveredKesehatan[] = 'Riwayat Kesehatan '.($item->anggota->nama ?? '');
            }
        }

        $recoveredStruktur = [];
        foreach (StrukturOrganisasi::all() as $item) {
            if (! in_array($item->id, $activeStrukturBefore)) {
                $recoveredStruktur[] = "Jabatan {$item->jabatan}";
            }
        }

        $totalRecoveredCount = count($recoveredAnggota) + count($recoveredDokumen) + count($recoveredKegiatan) +
                               count($recoveredUsers) + count($recoveredKesehatan) + count($recoveredStruktur);

        return [
            'snapshot' => $snapshotName,
            'total_recovered' => $totalRecoveredCount,
            'recovered' => [
                'anggota' => $recoveredAnggota,
                'dokumen' => $recoveredDokumen,
                'kegiatan' => $recoveredKegiatan,
                'user' => $recoveredUsers,
                'kesehatan' => $recoveredKesehatan,
                'struktur' => $recoveredStruktur,
            ],
        ];
    }

    /**
     * Delete a backup file from server.
     */
    public function deleteBackup(string $filename): void
    {
        $filePath = self::getBackupDir().DIRECTORY_SEPARATOR.$filename;
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
    }

    /**
     * Generate SQL dump string for all tables.
     */
    private function generateSqlDump(): string
    {
        $pdo = DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();

        $tables = DB::select('SHOW TABLES');
        $tableKey = 'Tables_in_'.$dbName;

        $out = "-- ========================================================\n";
        $out .= "-- Database Backup: {$dbName}\n";
        $out .= '-- Date & Time: '.date('Y-m-d H:i:s')."\n";
        $out .= "-- ========================================================\n\n";

        $out .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $out .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
        $out .= "START TRANSACTION;\n";
        $out .= "SET time_zone = \"+00:00\";\n\n";

        foreach ($tables as $tObj) {
            $table = $tObj->$tableKey ?? current((array) $tObj);

            // Get Create Table query
            $createRes = DB::select("SHOW CREATE TABLE `{$table}`");
            $createSql = $createRes[0]->{'Create Table'} ?? null;

            if (! $createSql) {
                continue;
            }

            $out .= "-- --------------------------------------------------------\n";
            $out .= "-- Table structure for `{$table}`\n";
            $out .= "-- --------------------------------------------------------\n";
            $out .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $out .= $createSql.";\n\n";

            // Get Table Data
            $rows = DB::table($table)->get();
            if ($rows->count() > 0) {
                $out .= "-- Data for `{$table}`\n";
                foreach ($rows->chunk(100) as $chunk) {
                    $insertValues = [];
                    foreach ($chunk as $row) {
                        $values = [];
                        foreach ((array) $row as $val) {
                            if (is_null($val)) {
                                $values[] = 'NULL';
                            } else {
                                $values[] = $pdo->quote($val);
                            }
                        }
                        $insertValues[] = '('.implode(', ', $values).')';
                    }
                    $out .= "INSERT INTO `{$table}` VALUES \n".implode(",\n", $insertValues).";\n";
                }
                $out .= "\n";
            }
        }

        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        $out .= "COMMIT;\n";

        return $out;
    }

    /**
     * Restore database from a .sql file.
     */
    private function restoreSqlFile(string $sqlFilePath): void
    {
        $sqlContent = File::get($sqlFilePath);

        if (empty(trim($sqlContent))) {
            throw new Exception('File SQL kosong.');
        }

        DB::unprepared('SET FOREIGN_KEY_CHECKS=0;');
        try {
            DB::unprepared($sqlContent);
        } catch (Exception $e) {
            DB::unprepared('SET FOREIGN_KEY_CHECKS=1;');
            throw new Exception('Error saat mengeksekusi file SQL: '.$e->getMessage());
        }
        DB::unprepared('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Restore database and files from a .zip file.
     */
    private function restoreZipFile(string $zipFilePath): void
    {
        $zip = new ZipArchive;
        if ($zip->open($zipFilePath) !== true) {
            throw new Exception('Gagal membuka file ZIP backup.');
        }

        $tempExtractDir = self::getBackupDir().DIRECTORY_SEPARATOR.'temp_restore_'.time();
        File::makeDirectory($tempExtractDir, 0755, true);

        $zip->extractTo($tempExtractDir);
        $zip->close();

        // 1. Restore Database SQL if present
        $sqlFile = $tempExtractDir.DIRECTORY_SEPARATOR.'database.sql';
        if (! File::exists($sqlFile)) {
            // Check if any .sql file exists inside extracted files
            $sqlFiles = File::glob($tempExtractDir.DIRECTORY_SEPARATOR.'*.sql');
            if (! empty($sqlFiles)) {
                $sqlFile = $sqlFiles[0];
            }
        }

        if (File::exists($sqlFile)) {
            $this->restoreSqlFile($sqlFile);
        }

        // 2. Restore Storage files (PDF files, photos, folders)
        $extractedStorageDir = $tempExtractDir.DIRECTORY_SEPARATOR.'storage';
        if (File::exists($extractedStorageDir)) {
            $targetStorageDir = storage_path('app/public');
            File::ensureDirectoryExists($targetStorageDir);
            File::copyDirectory($extractedStorageDir, $targetStorageDir);
        }

        // Clean up temporary extraction directory
        File::deleteDirectory($tempExtractDir);
    }

    /**
     * Helper to format bytes into readable KB/MB string.
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2).' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        }

        return $bytes.' B';
    }
}
