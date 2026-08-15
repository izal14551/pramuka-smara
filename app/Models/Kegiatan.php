<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kegiatan extends Model
{
    use SoftDeletes;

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
        return $this->hasMany(PesertaKegiatan::class)->withTrashed();
    }

    public function dokumentasi()
    {
        return $this->hasMany(DokumentasiKegiatan::class)->withTrashed();
    }

    public function absensi()
    {
        return $this->hasMany(AbsensiKegiatan::class)->withTrashed();
    }

    public function dokumen()
    {
        return $this->hasMany(
            DokumenKegiatan::class
        )->withTrashed();
    }
}
