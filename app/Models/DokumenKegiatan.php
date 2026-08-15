<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DokumenKegiatan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kegiatan_id',
        'jenis_dokumen',
        'nama_dokumen',
        'file',
        'deskripsi',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class)->withTrashed();
    }
}
