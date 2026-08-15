<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Kesehatan;
use App\Services\DocumentStorageService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KesehatanController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdmin(),
            403,
            'Anda tidak memiliki hak akses.'
        );
    }

    private function hitungStatus($request)
    {
        $totalKondisi = 0;

        foreach ([
            $request->riwayat_penyakit,
            $request->alergi,
            $request->kondisi_khusus,
        ] as $field) {

            if (! empty(trim($field))) {

                $data = array_filter(
                    array_map(
                        'trim',
                        explode(',', $field)
                    )
                );

                $totalKondisi += count($data);
            }
        }

        if ($totalKondisi == 0) {

            return 'Layak';

        } elseif ($totalKondisi <= 2) {

            return 'Perlu Perhatian';

        }

        return 'Tidak Disarankan';
    }

    public function index(Request $request)
    {
        $search = $request->search;

        $data = Kesehatan::with('anggota')
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('golongan_darah', 'like', "%{$search}%")
                        ->orWhere('riwayat_penyakit', 'like', "%{$search}%")
                        ->orWhere('alergi', 'like', "%{$search}%")
                        ->orWhere('kondisi_khusus', 'like', "%{$search}%")
                        ->orWhere('status_kelayakan', 'like', "%{$search}%")
                        ->orWhereHas('anggota', function ($q) use ($search) {
                            $q->where('nama', 'like', "%{$search}%");
                        });

                });

            })
            ->join('anggotas', 'kesehatans.anggota_id', '=', 'anggotas.id')
            ->orderBy('anggotas.nama', 'asc')
            ->select('kesehatans.*')
            ->paginate(10)
            ->withQueryString();

        return view(
            'kesehatan.index',
            compact(
                'data',
                'search'
            )
        );
    }

    public function create()
    {
        $this->checkAdmin();

        $anggota = Anggota::whereDoesntHave('kesehatan')
            ->orderBy('nama')
            ->get();

        return view('kesehatan.create', compact('anggota'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([

            'anggota_id' => 'required',

            'status_mode' => 'required|in:otomatis,Layak,Perlu Perhatian,Tidak Disarankan',

        ]);

        if (Kesehatan::where('anggota_id', $request->anggota_id)->exists()) {

            return back()

                ->withInput()

                ->with('error', 'Anggota tersebut sudah memiliki data riwayat kesehatan.');

        }

        Kesehatan::create([
            'anggota_id' => $request->anggota_id,
            'golongan_darah' => $request->golongan_darah,
            'riwayat_penyakit' => $request->riwayat_penyakit,
            'alergi' => $request->alergi,
            'kondisi_khusus' => $request->kondisi_khusus,
            'status_kelayakan' => $request->status_mode == 'otomatis'
                ? $this->hitungStatus($request)
                : $request->status_mode,
        ]);

        $this->generatePdf(false);

        return redirect()->route('kesehatan.index')
            ->with('success', 'Data kesehatan berhasil ditambahkan.');
    }

    public function edit(Kesehatan $kesehatan)
    {
        $this->checkAdmin();

        return view('kesehatan.edit', [
            'kesehatan' => $kesehatan,
            'anggota' => Anggota::all(),
        ]);
    }

    public function update(Request $request, Kesehatan $kesehatan)
    {
        $this->checkAdmin();
        $request->validate([

            'anggota_id' => 'required',

            'status_mode' => 'required|in:otomatis,Layak,Perlu Perhatian,Tidak Disarankan',

        ]);

        $kesehatan->update([
            'anggota_id' => $request->anggota_id,
            'golongan_darah' => $request->golongan_darah,
            'riwayat_penyakit' => $request->riwayat_penyakit,
            'alergi' => $request->alergi,
            'kondisi_khusus' => $request->kondisi_khusus,
            'status_kelayakan' => $request->status_mode == 'otomatis'
                ? $this->hitungStatus($request)
                : $request->status_mode,
        ]);

        $this->generatePdf(false);

        return redirect()->route('kesehatan.index')
            ->with('success', 'Data kesehatan berhasil diperbarui.');
    }

    public function destroy(Kesehatan $kesehatan)
    {
        $this->checkAdmin();

        $kesehatan->delete();

        $this->generatePdf(false);

        return redirect()->route('kesehatan.index')
            ->with('success', 'Data kesehatan berhasil dihapus.');
    }

    public function generatePdf($redirect = true)
    {
        $this->checkAdmin();

        $tahun = date('Y');

        $kesehatan = Kesehatan::with('anggota')
            ->join('anggotas', 'kesehatans.anggota_id', '=', 'anggotas.id')
            ->orderBy('anggotas.nama', 'asc')
            ->select('kesehatans.*')
            ->get();

        $pdf = Pdf::loadView(
            'pdf.kesehatan',
            compact('kesehatan', 'tahun')
        )->setPaper('A4', 'landscape');

        DocumentStorageService::saveGeneratedDocument(
            'Riwayat Kesehatan '.$tahun,
            'Riwayat Kesehatan',
            'Data riwayat kesehatan otomatis',
            DocumentStorageService::KESEHATAN,
            DocumentStorageService::generateFilename('Riwayat_Kesehatan'),
            $pdf->output(),
            auth()->id()
        );

        if ($redirect) {
            return redirect()
                ->route('dokumen.index')
                ->with('success', 'PDF Riwayat Kesehatan berhasil diperbarui dan diarsipkan.');
        }

        return true;
    }
}
