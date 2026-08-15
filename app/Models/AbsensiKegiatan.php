<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiKegiatan extends Model
{
    protected $fillable = [

        'kegiatan_id',

        'anggota_id',

        'status_kehadiran',

        'keterangan',

    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}
