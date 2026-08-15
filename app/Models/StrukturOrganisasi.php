<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StrukturOrganisasi extends Model
{
    use SoftDeletes;

    protected $table = 'struktur_organisasis';

    protected $fillable = [
        'anggota_id',
        'jabatan',
        'periode',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    public function anggota()
    {
        return $this->belongsTo(Anggota::class)->withTrashed();
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Jabatan (Urutan Hirarki Resmi Ambalan)
    |--------------------------------------------------------------------------
    */

    public static function daftarJabatan()
    {
        return [
            'Ka Mabigus',

            'Pembina 1',
            'Pembina 2',
            'Pembina 3',
            'Pembina 4',

            'Pelatih 1',
            'Pelatih 2',

            'Pradana Putra',
            'Pradana Putri',

            'Jurdat Putra',
            'Jurdat Putri',

            'Kerani Putra',
            'Kerani Putri',

            'Juang Putra',
            'Juang Putri',

            'Tekpram',
            'Humas',
            'Satgas',
            'Danus',
            'Perkap',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Kuota Maksimal Tiap Jabatan
    |--------------------------------------------------------------------------
    */

    public static function kuotaJabatan($jabatan)
    {
        return match ($jabatan) {
            'Ka Mabigus' => 1,
            'Pembina 1' => 1,
            'Pembina 2' => 1,
            'Pembina 3' => 1,
            'Pembina 4' => 1,
            'Pelatih 1' => 1,
            'Pelatih 2' => 1,
            'Pradana Putra' => 1,
            'Pradana Putri' => 1,
            'Jurdat Putra' => 1,
            'Jurdat Putri' => 1,
            'Kerani Putra' => 1,
            'Kerani Putri' => 1,
            'Juang Putra' => 1,
            'Juang Putri' => 1,
            'Evabang' => 8,
            'Tekpram' => 8,
            'Perkap' => 8,
            'Humas' => 8,
            'Giat' => 8,
            'Satgas' => 8,
            'Danus' => 8,
            default => 10,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Urutan Jabatan untuk Penyortiran
    |--------------------------------------------------------------------------
    */

    public static function urutanJabatan()
    {
        return self::daftarJabatan();
    }

    /*
    |--------------------------------------------------------------------------
    | CASE SQL untuk ORDER BY
    |--------------------------------------------------------------------------
    */

    public static function orderByJabatanSql()
    {
        $case = 'CASE';

        foreach (self::urutanJabatan() as $index => $jabatan) {
            $case .= " WHEN jabatan='{$jabatan}' THEN {$index}";
        }

        $case .= ' ELSE 999 END';

        return $case;
    }
}
