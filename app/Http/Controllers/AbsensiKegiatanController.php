<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class AbsensiKegiatanController extends Controller
{
    /**
     * Menampilkan halaman absensi kegiatan.
     */
    public function create($id)
    {
        $kegiatan = Kegiatan::with([
            'peserta.anggota',
            'peserta.anggota.kesehatan',
        ])->findOrFail($id);

        return view(
            'kegiatan.absensi',
            compact('kegiatan')
        );
    }

    /**
     * Menyimpan data absensi.
     */
    public function store(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if ($request->has('absensi')) {

            foreach ($request->absensi as $anggotaId => $status) {

                Absensi::updateOrCreate(

                    [
                        'kegiatan_id' => $kegiatan->id,
                        'anggota_id' => $anggotaId,
                    ],

                    [
                        'status' => $status,
                    ]

                );

            }

        }

        return redirect()
            ->route('kegiatan.absensi', $kegiatan->id)
            ->with(
                'success',
                'Absensi berhasil disimpan.'
            );
    }
}
