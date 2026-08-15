<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbsensiKegiatan extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'kegiatan_id',

        'anggota_id',

        'status_kehadiran',

        'keterangan',

    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class)->withTrashed();
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class)->withTrashed();
    }
}
