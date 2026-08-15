<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Services\DocumentStorageService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdmin(),
            403,
            'Anda tidak memiliki hak akses.'
        );
    }

    public function index(Request $request)
    {
        $search = $request->search;

        $data = Anggota::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhere('angkatan', 'like', "%{$search}%");
            });
        })
            ->orderBy('nama', 'asc')
            ->paginate(10);

        return view('anggota.index', compact('data', 'search'));
    }

    public function create()
    {
        $this->checkAdmin();

        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $data = $this->validateData($request);

        Anggota::create($data);

        // $this->generatePdf(false);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggotum)
    {
        $this->checkAdmin();

        return view('anggota.edit', [
            'anggota' => $anggotum,
        ]);
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $this->checkAdmin();

        $anggotum->update(
            $this->validateData($request)
        );

        $this->generatePdf(false);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggotum)
    {
        $this->checkAdmin();

        $anggotum->delete();

        $this->generatePdf(false);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }

    public function generatePdf($redirect = true)
    {
        $this->checkAdmin();

        $anggota = Anggota::orderBy('nama', 'asc')->get();

        $pdf = Pdf::loadView(
            'pdf.anggota',
            compact('anggota')
        )->setPaper('A4', 'landscape')
            ->setOption([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
            ]);

        $filename = DocumentStorageService::generateFilename(
            'Data_Anggota'
        );

        DocumentStorageService::saveGeneratedDocument(
            'Data Anggota '.date('Y'),
            'Data Anggota',
            'Data anggota otomatis',
            DocumentStorageService::ANGGOTA,
            $filename,
            $pdf->output(),
            auth()->id()
        );

        if ($redirect) {
            return redirect()
                ->route('dokumen.index')
                ->with('success', 'PDF Data Anggota berhasil diperbarui dan diarsipkan.');
        }

        return true;
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama' => 'required',
            'nis' => 'nullable',
            'kelas' => 'nullable',
            'angkatan' => 'nullable',
            'jenis_kelamin' => 'required',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
            'status' => 'required|in:Aktif,Alumni,Purna,Nonaktif',
        ]);
    }
}
