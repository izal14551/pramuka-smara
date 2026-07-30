<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\PesertaKegiatan;
use App\Services\DocumentStorageService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403, 'Anda tidak memiliki hak akses.');
    }

    private function refreshPdf(): void
    {
        $this->generatePdfAuto(false);
    }

    private function validateKegiatan(Request $request): array
    {
        return $request->validate([
            'nama_kegiatan' => 'required',
            'tanggal_kegiatan' => 'required',
            'status' => 'nullable',
        ]);
    }

    public function index()
    {
        $data = Kegiatan::with('peserta')->latest()->paginate(10);

        return view('kegiatan.index', compact('data'));
    }

    public function create()
    {
        $this->checkAdmin();
        $anggota = Anggota::with('kesehatan')->get();

        return view('kegiatan.create', compact('anggota'));
    }

    public function generatePdf($redirect = true)
    {
        $this->checkAdmin();

        $tahun = date('Y');

        $kegiatan = Kegiatan::with('peserta')
            ->orderBy('tanggal_kegiatan', 'desc')
            ->get();

        $pdf = Pdf::loadView(
            'pdf.kegiatan',
            compact('kegiatan', 'tahun')
        )->setPaper('A4', 'landscape');

        DocumentStorageService::saveGeneratedDocument(
            'Data Kegiatan '.$tahun,
            DocumentStorageService::CATEGORY_DATA_KEGIATAN,
            'Data kegiatan otomatis',
            DocumentStorageService::DATA_KEGIATAN,
            DocumentStorageService::generateFilename('Data_Kegiatan'),
            $pdf->output(),
            auth()->id()
        );

        if ($redirect) {
            return redirect()
                ->route('dokumen.index')
                ->with('success', 'PDF Data Kegiatan berhasil diperbarui dan diarsipkan.');
        }

        return true;
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $this->validateKegiatan($request);

        $kegiatan = Kegiatan::create($request->only(
            'nama_kegiatan',
            'tanggal_kegiatan',
            'lokasi',
            'jenis_kegiatan',
            'status',
            'deskripsi'
        ));

        if ($request->anggota_id) {
            foreach ($request->anggota_id as $anggotaId) {
                $anggota = Anggota::with('kesehatan')->find($anggotaId);

                PesertaKegiatan::create([
                    'kegiatan_id' => $kegiatan->id,
                    'anggota_id' => $anggotaId,
                    'status_kelayakan' => $anggota->kesehatan->status_kelayakan ?? 'Layak',
                    'deskripsi' => $request->deskripsi,
                ]);
            }
        }

        $this->refreshPdf();

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        $this->checkAdmin();

        return view('kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $this->checkAdmin();

        $this->validateKegiatan($request);

        $kegiatan->update($request->only(
            'nama_kegiatan',
            'tanggal_kegiatan',
            'lokasi',
            'jenis_kegiatan',
            'status',
            'deskripsi'
        ));

        $this->refreshPdf();

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $this->checkAdmin();

        PesertaKegiatan::where('kegiatan_id', $kegiatan->id)->delete();
        $kegiatan->delete();

        $this->refreshPdf();

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    public function peserta($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $pesertaList = PesertaKegiatan::with('anggota.kesehatan')
            ->where('kegiatan_id', $id)
            ->paginate(10);

        return view('kegiatan.peserta', compact('kegiatan', 'pesertaList'));
    }

    public function editPeserta($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $anggota = Anggota::orderBy('nama')->get();

        $pesertaTerpilih = $kegiatan->peserta
            ->pluck('anggota_id')
            ->toArray();

        return view(
            'kegiatan.edit-peserta',
            compact(
                'kegiatan',
                'anggota',
                'pesertaTerpilih'
            )
        );
    }

    public function updatePeserta(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        // Hapus seluruh peserta lama
        $kegiatan->peserta()->delete();

        // Jika ada peserta yang dipilih
        if ($request->has('anggota_id')) {

            foreach ($request->anggota_id as $anggotaId) {

                $anggota = Anggota::with('kesehatan')->find($anggotaId);

                $statusKelayakan = 'Layak';

                if ($anggota && $anggota->kesehatan) {
                    $statusKelayakan = $anggota->kesehatan->status_kelayakan;
                }

                $kegiatan->peserta()->create([
                    'anggota_id' => $anggotaId,
                    'status_kelayakan' => $statusKelayakan,
                ]);
            }
        }

        $this->refreshPdf();

        return redirect()
            ->route('kegiatan.detail', $kegiatan->id)
            ->with('success', 'Peserta kegiatan berhasil diperbarui.');
    }

    public function detail($id)
    {
        $kegiatan = Kegiatan::with(['peserta.anggota', 'dokumentasi', 'absensi'])->findOrFail($id);

        return view('kegiatan.detail', compact('kegiatan'));
    }

    public function generatePdfAuto($redirect = true)
    {
        $this->checkAdmin();

        $tahun = date('Y');
        $kegiatan = Kegiatan::with('peserta')->get();

        $pdf = Pdf::loadView('pdf.kegiatan', compact('kegiatan', 'tahun'));

        DocumentStorageService::saveGeneratedDocument(
            'Data Kegiatan '.$tahun,
            DocumentStorageService::CATEGORY_DATA_KEGIATAN,
            'Data kegiatan otomatis',
            DocumentStorageService::DATA_KEGIATAN,
            DocumentStorageService::generateFilename('Data_Kegiatan'),
            $pdf->output(),
            auth()->id()
        );

        if ($redirect) {
            return redirect()->route('dokumen.index')
                ->with('success', 'PDF Data Kegiatan berhasil diperbarui.');
        }

        return true;
    }

    public function generateLaporan($id)
    {
        $this->checkAdmin();
        $start = microtime(true);
        $kegiatan = Kegiatan::select(
            'id',
            'nama_kegiatan',
            'tanggal_kegiatan',
            'lokasi',
            'status',
            'deskripsi'
        )
            ->with([

                    'peserta' => function ($q) {
                        $q->select(
                            'id',
                            'kegiatan_id',
                            'anggota_id',
                            'status_kelayakan'
                        );
                    },

                    'peserta.anggota:id,nama,kelas',

                    'peserta.anggota.kesehatan:id,anggota_id,status_kelayakan',

                    'absensi' => function ($q) {
                        $q->select(
                            'id',
                            'kegiatan_id',
                            'anggota_id',
                            'status_kehadiran'
                        );
                    },

                    'absensi.anggota:id,nama,kelas',

                    'dokumentasi' => function ($q) {
                        $q->select(
                            'id',
                            'kegiatan_id',
                            'judul_dokumentasi',
                            'deskripsi',
                            'file'
                        )
                            ->latest()
                            ->limit(6);
                    },

                ])
            ->findOrFail($id);
        logger('QUERY : '.round(microtime(true) - $start, 2).' detik');

        $tahun = date('Y');

        $pdf = Pdf::loadView(
            'pdf.laporan-kegiatan',
            compact('kegiatan', 'tahun')
        );

        logger('LOAD VIEW : '.round(microtime(true) - $start, 2).' detik');

        /*
        |--------------------------------------------------------------------------
        | RENDER PDF
        |--------------------------------------------------------------------------
        */

        $output = $pdf->output();

        logger('RENDER PDF : '.round(microtime(true) - $start, 2).' detik');

        /*
        |--------------------------------------------------------------------------
        | SIMPAN DOKUMEN
        |--------------------------------------------------------------------------
        */

        DocumentStorageService::saveGeneratedDocument(
            'Laporan '.$kegiatan->nama_kegiatan,
            DocumentStorageService::CATEGORY_LAPORAN_KEGIATAN,
            'Laporan lengkap kegiatan otomatis',
            DocumentStorageService::LAPORAN_KEGIATAN,
            'Laporan_Kegiatan_'.$kegiatan->id.'_'.$tahun.'.pdf',
            $output,
            auth()->id()
        );
        logger('SELESAI : '.round(microtime(true) - $start, 2).' detik');

        return redirect()->route('dokumen.index')
            ->with('success','Laporan kegiatan berhasil dibuat.');
    }
}
