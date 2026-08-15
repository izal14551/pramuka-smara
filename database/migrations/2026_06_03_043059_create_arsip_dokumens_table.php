<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_dokumens', function (Blueprint $table) {

            $table->id();

            $table->string('nama_file');

            $table->string('kategori');

            $table->string('tahun');

            $table->string('file');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_dokumens');
    }
};
