<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {

            $table->id();

            $table->foreignId('kegiatan_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('anggota_id')
                ->constrained()
                ->onDelete('cascade');

            $table->enum('status', [

                'Hadir',
                'Izin',
                'Sakit',
                'Tidak Hadir',

            ]);

            $table->timestamps();

        });
    }
};
