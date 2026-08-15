<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kesehatan extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'anggota_id',

        'golongan_darah',

        'riwayat_penyakit',

        'alergi',

        'kondisi_khusus',

        'status_kelayakan',

    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class)->withTrashed();
    }
}
