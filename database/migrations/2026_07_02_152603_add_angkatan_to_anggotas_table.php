<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('anggotas', 'angkatan')) {

            Schema::table('anggotas', function (Blueprint $table) {

                $table->string('angkatan')
                    ->nullable()
                    ->after('kelas');

            });

        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('anggotas', 'angkatan')) {

            Schema::table('anggotas', function (Blueprint $table) {

                $table->dropColumn('angkatan');

            });

        }
    }
};
