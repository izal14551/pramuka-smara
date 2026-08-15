<?php

namespace App\Console\Commands;

use App\Models\Dokumen;
use App\Services\DocumentStorageService;
use Illuminate\Console\Command;

class DeleteExpiredDocuments extends Command
{
    /**
     * Nama command
     */
    protected $signature = 'dokumen:cleanup';

    /**
     * Deskripsi command
     */
    protected $description = 'Menghapus arsip dokumen yang telah melewati masa retensi';

    public function handle(): int
    {
        $dokumenKadaluarsa = Dokumen::whereNotNull('retensi_sampai')
            ->whereDate('retensi_sampai', '<=', now())
            ->get();

        $jumlah = 0;

        foreach ($dokumenKadaluarsa as $dokumen) {

            DocumentStorageService::deleteDocument($dokumen);

            $jumlah++;
        }

        $this->info("Selesai. {$jumlah} dokumen berhasil dihapus.");

        return self::SUCCESS;
    }
}
