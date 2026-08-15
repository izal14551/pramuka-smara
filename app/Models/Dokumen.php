<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $fillable = [

        'judul_dokumen',

        'kategori',

        'deskripsi',

        'file',

        'user_id',

        'retensi_sampai',

    ];

    protected $casts = [

        'retensi_sampai' => 'date',

    ];
}
