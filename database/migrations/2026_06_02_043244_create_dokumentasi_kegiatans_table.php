<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi_kegiatans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('kegiatan_id')
                ->constrained('kegiatans')
                ->onDelete('cascade');

            $table->string('judul_dokumentasi');

            $table->enum('jenis_dokumentasi', [

                'Foto Kegiatan',

                'LPJ Kegiatan',

                'Dokumentasi PDF',

            ]);

            $table->string('file');

            $table->text('deskripsi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_kegiatans');
    }
};
