<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dokumen extends Model
{
    use SoftDeletes;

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

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
