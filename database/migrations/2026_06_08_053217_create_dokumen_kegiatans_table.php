<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_kegiatans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('kegiatan_id');

            $table->string('jenis_dokumen');

            $table->string('nama_dokumen');

            $table->string('file');

            $table->text('deskripsi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_kegiatans');
    }
};
