<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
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
        return $this->hasOne(Kesehatan::class);
    }

    public function pesertaKegiatan()
    {
        return $this->hasMany(PesertaKegiatan::class);
    }

    public function struktur()
    {
        return $this->hasOne(StrukturOrganisasi::class);
    }
}
