<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DokumentasiKegiatan extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'kegiatan_id',

        'judul_dokumentasi',

        'jenis_dokumentasi',

        'file',

        'deskripsi',

    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class)->withTrashed();
    }
}
