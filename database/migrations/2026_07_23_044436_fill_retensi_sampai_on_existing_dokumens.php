<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $dokumens = DB::table('dokumens')
            ->whereNull('retensi_sampai')
            ->get();

        foreach ($dokumens as $dokumen) {

            DB::table('dokumens')
                ->where('id', $dokumen->id)
                ->update([
                    'retensi_sampai' => Carbon::parse($dokumen->created_at)
                        ->addYears(5)
                        ->toDateString(),
                ]);

        }
    }

    public function down(): void
    {
        DB::table('dokumens')
            ->update([
                'retensi_sampai' => null,
            ]);
    }
};
