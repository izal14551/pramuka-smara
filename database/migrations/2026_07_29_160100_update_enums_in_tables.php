<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('anggotas') && Schema::hasColumn('anggotas', 'status')) {
            DB::statement("ALTER TABLE anggotas MODIFY COLUMN status ENUM('Aktif', 'Alumni', 'Purna', 'Nonaktif') DEFAULT 'Aktif'");
        }

        if (Schema::hasTable('kesehatans') && Schema::hasColumn('kesehatans', 'status_kelayakan')) {
            DB::statement("ALTER TABLE kesehatans MODIFY COLUMN status_kelayakan ENUM('Layak', 'Perlu Perhatian', 'Tidak Disarankan') NOT NULL DEFAULT 'Layak'");
        }

        if (Schema::hasTable('peserta_kegiatans') && Schema::hasColumn('peserta_kegiatans', 'status_kelayakan')) {
            DB::statement("ALTER TABLE peserta_kegiatans MODIFY COLUMN status_kelayakan ENUM('Layak', 'Perlu Perhatian', 'Tidak Disarankan') NOT NULL DEFAULT 'Layak'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('anggotas') && Schema::hasColumn('anggotas', 'status')) {
            DB::statement("ALTER TABLE anggotas MODIFY COLUMN status ENUM('Aktif', 'Tidak Aktif') DEFAULT 'Aktif'");
        }

        if (Schema::hasTable('kesehatans') && Schema::hasColumn('kesehatans', 'status_kelayakan')) {
            DB::statement("ALTER TABLE kesehatans MODIFY COLUMN status_kelayakan ENUM('Layak', 'Perlu Perhatian') DEFAULT 'Layak'");
        }

        if (Schema::hasTable('peserta_kegiatans') && Schema::hasColumn('peserta_kegiatans', 'status_kelayakan')) {
            DB::statement("ALTER TABLE peserta_kegiatans MODIFY COLUMN status_kelayakan ENUM('Layak', 'Perlu Perhatian')");
        }
    }
};
