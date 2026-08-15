<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Anggota extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nama',
        'nis',
        'kelas',
        'angkatan',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'status',
    ];

    public function kesehatan()
    {
        return $this->hasOne(Kesehatan::class)->withTrashed();
    }

    public function pesertaKegiatan()
    {
        return $this->hasMany(PesertaKegiatan::class)->withTrashed();
    }

    public function struktur()
    {
        return $this->hasOne(StrukturOrganisasi::class)->withTrashed();
    }
}
