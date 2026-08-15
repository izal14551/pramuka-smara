<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumentasiKegiatan extends Model
{
    protected $fillable = [

        'kegiatan_id',

        'judul_dokumentasi',

        'jenis_dokumentasi',

        'file',

        'deskripsi',

    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
