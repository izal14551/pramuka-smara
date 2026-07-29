<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\StrukturOrganisasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Services\DocumentStorageService;

class StrukturOrganisasiController extends Controller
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

        $urutan = $this->urutanJabatan();

        $case = "CASE";

        foreach ($urutan as $i => $jabatan) {

            $case .= " WHEN jabatan='{$jabatan}' THEN {$i}";

        }

        $case .= " END";

        $data = StrukturOrganisasi::with('anggota')

            ->when($search, function ($query) use ($search) {

                $query->where('jabatan', 'like', "%{$search}%")

                    ->orWhere('periode', 'like', "%{$search}%")

                    ->orWhereHas('anggota', function ($q) use ($search) {

                        $q->where('nama', 'like', "%{$search}%");

                    });

            })

            ->orderByRaw($case)

            ->orderBy('anggota_id')

            ->paginate(10)

            ->withQueryString();

        return view(
            'struktur-organisasi.index',
            compact(
                'data',
                'search'
            )
        );
    }

    public function create()
    {
        $this->checkAdmin();

        return view('struktur-organisasi.create',[
            'anggota'=>Anggota::where('status','Aktif')
                ->whereNotIn('id',StrukturOrganisasi::pluck('anggota_id'))
                ->orderBy('nama')->get(),
            'jabatan'=>StrukturOrganisasi::daftarJabatan()
        ]);
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'anggota_id'=>'required|exists:anggotas,id',
            'jabatan'=>'required',
            'periode'=>'required'
        ]);

        if(StrukturOrganisasi::where('anggota_id',$request->anggota_id)->exists()){
            return back()->withInput()->withErrors([
                'anggota_id'=>'Anggota tersebut sudah menjadi pengurus.'
            ]);
        }

        if(StrukturOrganisasi::where('jabatan',$request->jabatan)->count()>=StrukturOrganisasi::kuotaJabatan($request->jabatan)){
            return back()->withInput()->withErrors([
                'jabatan'=>'Kuota jabatan sudah penuh.'
            ]);
        }

        StrukturOrganisasi::create($request->only('anggota_id','jabatan','periode'));

        $this->generatePdf(false);

        return redirect()
            ->route('struktur-organisasi.index')
            ->with(
                'success',
                'Struktur organisasi berhasil ditambahkan.'
            );
    }

    public function edit($id)
    {
        $this->checkAdmin();

        return view('struktur-organisasi.edit',[
            'struktur'=>StrukturOrganisasi::findOrFail($id),
            'anggota'=>Anggota::where('status','Aktif')->orderBy('nama')->get(),
            'jabatan'=>StrukturOrganisasi::daftarJabatan()
        ]);
    }

    public function update(Request $request,$id)
    {
        $this->checkAdmin();

        $request->validate([
            'anggota_id'=>'required|exists:anggotas,id',
            'jabatan'=>'required',
            'periode'=>'required'
        ]);

        $struktur=StrukturOrganisasi::findOrFail($id);

        $struktur->update($request->only('anggota_id','jabatan','periode'));

        $this->generatePdf(false);

        return redirect()->route('struktur-organisasi.index')
            ->with('success','Struktur organisasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->checkAdmin();

        StrukturOrganisasi::findOrFail($id)->delete();

        $this->generatePdf(false);

        return redirect()->route('struktur-organisasi.index')
            ->with('success','Struktur organisasi berhasil dihapus.');
    }

    private function urutanJabatan()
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

    public function generatePdf($redirect=true)
    {
        $this->checkAdmin();

        $urutan = $this->urutanJabatan();

        $case="CASE";
        foreach($urutan as $i=>$jabatan){
            $case.=" WHEN jabatan='{$jabatan}' THEN {$i}";
        }
        $case.=" END";

        $tahun=date('Y');

        $struktur=StrukturOrganisasi::with('anggota')
            ->orderByRaw($case)
            ->get();

        $pdf=Pdf::loadView('pdf.struktur-organisasi',compact('struktur','tahun'));

        DocumentStorageService::saveGeneratedDocument(
            'Struktur Organisasi '.$tahun,
            'Struktur Organisasi',
            'Dokumen struktur organisasi otomatis.',
            DocumentStorageService::STRUKTUR,
            DocumentStorageService::generateFilename('Struktur_Organisasi'),
            $pdf->output(),
            auth()->id()
        );

        if($redirect){
            return redirect()->route('dokumen.index')
                ->with('success','PDF Struktur Organisasi berhasil diperbarui dan diarsipkan.');
        }

        return true;
    }
}
