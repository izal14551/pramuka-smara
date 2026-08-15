<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Dokumen;
use App\Models\Kegiatan;
use App\Models\Kesehatan;
use App\Models\StrukturOrganisasi;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | USER LOGIN
        |--------------------------------------------------------------------------
        */

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK DASHBOARD
        |--------------------------------------------------------------------------
        */

        $totalAnggota = Anggota::count();

        $totalPengurus = StrukturOrganisasi::count();

        $totalKesehatan = Kesehatan::count();

        $totalKegiatan = Kegiatan::count();

        $totalDokumen = Dokumen::count();

        $dokumenAkanExpired = Dokumen::whereNotNull('retensi_sampai')
            ->whereBetween('retensi_sampai', [
                Carbon::today(),
                Carbon::today()->addDays(30),
            ])
            ->orderBy('retensi_sampai')
            ->get();

        $totalDokumenExpired = $dokumenAkanExpired->count();

        $totalUser = User::count();

        /*
        |--------------------------------------------------------------------------
        | DOKUMEN TERBARU
        |--------------------------------------------------------------------------
        */

        $dokumenTerbaru = Dokumen::latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | KEGIATAN TERBARU
        |--------------------------------------------------------------------------
        */

        $kegiatanTerbaru = Kegiatan::latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | DATA DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('dashboard', [

            'user' => $user,

            'isAdmin' => $user->isAdmin(),

            'totalAnggota' => $totalAnggota,

            'totalPengurus' => $totalPengurus,

            'totalKesehatan' => $totalKesehatan,

            'totalKegiatan' => $totalKegiatan,

            'totalDokumen' => $totalDokumen,

            'totalUser' => $totalUser,

            'dokumenTerbaru' => $dokumenTerbaru,

            'kegiatanTerbaru' => $kegiatanTerbaru,

            'dokumenAkanExpired' => $dokumenAkanExpired,

            'totalDokumenExpired' => $totalDokumenExpired,

        ]);
    }

    public function expired()
    {
        $dokumen = Dokumen::whereNotNull('retensi_sampai')
            ->whereBetween('retensi_sampai', [
                Carbon::today(),
                Carbon::today()->addDays(30),
            ])
            ->orderBy('retensi_sampai')
            ->get();

        return view('dokumen.expired', compact('dokumen'));
    }
}
