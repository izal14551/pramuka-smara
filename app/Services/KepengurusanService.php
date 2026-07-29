<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\DokumentasiKegiatan;
use App\Models\Kegiatan;
use App\Models\Kesehatan;
use App\Models\PesertaKegiatan;
use App\Models\StrukturOrganisasi;
use Illuminate\Support\Facades\DB;

class KepengurusanService
{
    public function selesaikan(): void
    {
        DokumentasiKegiatan::query()->delete();

        Absensi::query()->delete();

        PesertaKegiatan::query()->delete();

        Kegiatan::query()->delete();

        Kesehatan::query()->delete();

        StrukturOrganisasi::query()->delete();

        Anggota::query()->delete();
    }
}