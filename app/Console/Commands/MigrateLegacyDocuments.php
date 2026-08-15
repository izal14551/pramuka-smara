<?php

namespace App\Console\Commands;

use App\Models\Dokumen;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class MigrateLegacyDocuments extends Command
{
    protected $signature = 'dokumen:migrate-legacy';

    protected $description = 'Migrasi dokumen lama dari public/arsip dan storage/dokumen ke storage/app/public/arsip';

    public function handle(): int
    {
        $this->info('=== MIGRASI DOKUMEN LAMA ===');

        $migrated = 0;
        $skipped = 0;
        $failed = 0;

        $documents = Dokumen::all();

        foreach ($documents as $dokumen) {

            $oldPath = $dokumen->file;

            // Sudah memakai struktur baru
            if (
                str_starts_with($oldPath, 'arsip/upload/') ||
                str_starts_with($oldPath, 'arsip/anggota/') ||
                str_starts_with($oldPath, 'arsip/struktur/') ||
                str_starts_with($oldPath, 'arsip/kesehatan/') ||
                str_starts_with($oldPath, 'arsip/kegiatan/')
            ) {
                $this->line("SKIP : {$oldPath}");
                $skipped++;

                continue;
            }

            // Tentukan folder tujuan
            if (str_contains($oldPath, 'Data_Anggota')) {
                $folder = 'arsip/anggota';
            } elseif (str_contains($oldPath, 'Struktur')) {
                $folder = 'arsip/struktur';
            } elseif (str_contains($oldPath, 'Riwayat_Kesehatan')) {
                $folder = 'arsip/kesehatan';
            } elseif (str_contains($oldPath, 'Laporan_Kegiatan')) {
                $folder = 'arsip/kegiatan';
            } else {
                $folder = 'arsip/upload';
            }

            $filename = basename($oldPath);
            $newPath = $folder.'/'.$filename;

            // Cari sumber file
            $legacyPublic = public_path($oldPath);
            $legacyStorage = storage_path('app/public/'.$oldPath);

            if (File::exists($legacyPublic)) {
                $contents = File::get($legacyPublic);
            } elseif (File::exists($legacyStorage)) {
                $contents = File::get($legacyStorage);
            } else {
                $this->error("GAGAL : {$oldPath} (file tidak ditemukan)");
                $failed++;

                continue;
            }

            Storage::disk('public')->put($newPath, $contents);

            $dokumen->update([
                'file' => $newPath,
            ]);

            $this->info("OK : {$oldPath} -> {$newPath}");
            $migrated++;
        }

        $this->newLine();
        $this->info('=== SELESAI ===');
        $this->table(
            ['Migrasi', 'Skip', 'Gagal'],
            [[$migrated, $skipped, $failed]]
        );

        $this->comment('Silakan cek storage/app/public/arsip dan tabel dokumens.');

        return self::SUCCESS;
    }
}
