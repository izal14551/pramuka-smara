<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function store(Request $request)
    {
        Absensi::updateOrCreate(

            [
                'kegiatan_id' => $request->kegiatan_id,
                'anggota_id' => $request->anggota_id,
            ],

            [
                'status' => $request->status,
            ]

        );

        return back()->with(
            'success',
            'Absensi berhasil disimpan'
        );
    }
}
