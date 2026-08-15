<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaKegiatan extends Model
{
    protected $fillable = [

        'kegiatan_id',

        'anggota_id',

        'status_kelayakan',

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
