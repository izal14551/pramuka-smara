<?php

namespace App\Services;

use App\Models\Dokumen;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DocumentStorageService
{
    const ROOT = 'arsip';

    const UPLOAD = 'arsip/upload';

    const ANGGOTA = 'arsip/anggota';

    const STRUKTUR = 'arsip/struktur';

    const KESEHATAN = 'arsip/kesehatan';

    const DATA_KEGIATAN = 'arsip/data-kegiatan';

    const LAPORAN_KEGIATAN = 'arsip/laporan-kegiatan';

    const CATEGORY_ANGGOTA = 'Data Anggota';

    const CATEGORY_STRUKTUR = 'Struktur Organisasi';

    const CATEGORY_KESEHATAN = 'Riwayat Kesehatan';

    const CATEGORY_DATA_KEGIATAN = 'Data Kegiatan';

    const CATEGORY_LAPORAN_KEGIATAN = 'Laporan Kegiatan';

    const CATEGORY_UPLOAD = 'Upload';

    public static function storeUpload(UploadedFile $file, string $folder = self::UPLOAD): string
    {
        return $file->store($folder, 'public');
    }

    public static function replaceFile(?string $oldFile, UploadedFile $newFile, string $folder = self::UPLOAD): string
    {
        self::deleteFile($oldFile);

        return self::storeUpload($newFile, $folder);
    }

    public static function storePdf(string $folder, string $filename, string $pdfContent): string
    {
        $path = $folder.'/'.$filename;
        Storage::disk('public')->put($path, $pdfContent);

        return $path;
    }

    public static function saveGeneratedDocument(
        string $title,
        string $category,
        string $description,
        string $folder,
        string $filename,
        string $pdfContent,
        int $userId
    ): Dokumen {

        $path = self::storePdf($folder, $filename, $pdfContent);

        return Dokumen::updateOrCreate(
            ['judul_dokumen' => $title],
            [
                'judul_dokumen' => $title,
                'kategori' => $category,
                'deskripsi' => $description,
                'file' => $path,
                'user_id' => $userId,

                // Masa retensi arsip 5 tahun
                'retensi_sampai' => now()->addYears(5),
            ]
        );
    }

    public static function archive(string $judul, string $kategori, string $file, int $userId, ?string $deskripsi = null): Dokumen
    {
        return Dokumen::create([
            'judul_dokumen' => $judul,
            'kategori' => $kategori,
            'deskripsi' => $deskripsi,
            'file' => $file,
            'user_id' => $userId,

            // Masa retensi arsip 5 tahun
            'retensi_sampai' => now()->addYears(5),
        ]);
    }

    public static function download(string $path)
    {
        $fullPath = storage_path('app/public/'.$path);
        abort_unless(File::exists($fullPath), 404, 'File tidak ditemukan.');

        return response()->download($fullPath, basename($path));
    }

    public static function url(?string $path): string
    {
        return empty($path) ? '#' : Storage::url($path);
    }

    public static function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function deleteDocument(Dokumen $dokumen): void
    {
        // Soft delete the document record, physical file will be kept for potential restore
        $dokumen->delete();
    }

    public static function updateUpload(Dokumen $dokumen, array $data, ?UploadedFile $newFile = null): Dokumen
    {
        if ($newFile) {
            $data['file'] = self::replaceFile($dokumen->file, $newFile, self::UPLOAD);
        } else {
            $data['file'] = $dokumen->file;
        }
        $dokumen->update($data);

        return $dokumen;
    }

    public static function generateFilename(string $prefix, string $extension = 'pdf'): string
    {
        return $prefix.'_'.date('Y').'.'.$extension;
    }
}
