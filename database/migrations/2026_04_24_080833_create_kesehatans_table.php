<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kesehatans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('anggota_id')
                ->constrained('anggotas')
                ->onDelete('cascade');

            $table->string('golongan_darah')->nullable();

            $table->text('riwayat_penyakit')->nullable();

            $table->text('alergi')->nullable();

            $table->text('kondisi_khusus')->nullable();

            $table->enum('status_kelayakan', [
                'Layak',
                'Perlu Perhatian',
            ])->default('Layak');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kesehatans');
    }
};
