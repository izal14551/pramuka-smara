<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = [

        'nama_kegiatan',
        'tanggal_kegiatan',
        'lokasi',
        'jenis_kegiatan',
        'status',
        'deskripsi',

    ];

    public function peserta()
    {
        return $this->hasMany(PesertaKegiatan::class);
    }

    public function dokumentasi()
    {
        return $this->hasMany(DokumentasiKegiatan::class);
    }

    public function absensi()
    {
        return $this->hasMany(AbsensiKegiatan::class);
    }

    public function dokumen()
    {
        return $this->hasMany(
            DokumenKegiatan::class
        );
    }
}
