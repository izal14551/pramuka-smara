<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Throwable;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Kesehatan;
use App\Models\PesertaKegiatan;
use App\Models\StrukturOrganisasi;
use App\Models\DokumentasiKegiatan;
use App\Models\Absensi;
use App\Services\KepengurusanService;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->isAdmin(),
            403,
            'Anda tidak memiliki hak akses.'
        );
    }

    public function index()
    {
        $this->checkAdmin();

        return view('periode.index');
    }

    public function selesaikan(KepengurusanService $service)
    {
        $this->checkAdmin();
        if (
            Anggota::count() == 0 &&
            StrukturOrganisasi::count() == 0 &&
            Kesehatan::count() == 0 &&
            Kegiatan::count() == 0
        ) {
            return redirect()
                ->route('periode.index')
                ->with(
                    'error',
                    'Tidak ada data aktif yang dapat diarsipkan.'
                );
        }

        try {

            DB::beginTransaction();

            app(AnggotaController::class)->generatePdf(false);

            app(StrukturOrganisasiController::class)->generatePdf(false);

            app(KesehatanController::class)->generatePdf(false);

            app(KegiatanController::class)->generatePdfAuto(false);

            $service->selesaikan();

            DB::commit();

            return redirect()
                ->route('dashboard')
                ->with(
                    'success',
                    'Masa kepengurusan berhasil diselesaikan. Arsip PDF tetap tersimpan.'
                );

        } catch (Throwable $e) {

            DB::rollBack();

            return redirect()
                ->route('periode.index')
                ->with(
                    'error',
                    'Terjadi kesalahan. Tidak ada data yang dihapus.'
                );

        }
    }
}