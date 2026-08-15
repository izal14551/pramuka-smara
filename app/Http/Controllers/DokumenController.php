<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Services\DocumentStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403, 'Anda tidak memiliki hak akses.');
    }

    public function index()
    {
        // Auto-sync: Soft-delete orphaned database records whose physical files are missing from storage disk
        Dokumen::whereNotNull('file')->get()->each(function ($doc) {
            if ($doc->file && ! Storage::disk('public')->exists($doc->file)) {
                $doc->delete();
            }
        });

        $data = Dokumen::orderBy('kategori')
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('kategori');

        return view('dokumen.index', compact('data'));
    }

    public function showKategori(Request $request, $kategori)
    {
        $kategori = urldecode($kategori);

        // Auto-sync: Soft-delete orphaned database records in this category whose physical files are missing
        Dokumen::where('kategori', $kategori)->whereNotNull('file')->get()->each(function ($doc) {
            if ($doc->file && ! Storage::disk('public')->exists($doc->file)) {
                $doc->delete();
            }
        });

        $dokumen = Dokumen::where('kategori', $kategori)
            ->when($request->search, function ($query) use ($request) {
                $query->where(
                    'judul_dokumen',
                    'like',
                    '%'.$request->search.'%'
                );
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | STATUS RETENSI
        |--------------------------------------------------------------------------
        */

        $dokumen->getCollection()->transform(function ($item) {

            $item->retensi_format =
                optional($item->retensi_sampai)->format('d-m-Y');
            if (empty($item->retensi_sampai)) {

                $item->status_retensi = '-';
                $item->badge_retensi = 'secondary';

                return $item;
            }

            $hari = now()->diffInDays($item->retensi_sampai, false);

            if ($hari < 0) {

                $item->status_retensi = 'Kadaluarsa';
                $item->badge_retensi = 'dark';

            } elseif ($hari <= 7) {

                $item->status_retensi = $hari.' Hari Lagi';
                $item->badge_retensi = 'danger';

            } elseif ($hari <= 30) {

                $item->status_retensi = $hari.' Hari Lagi';
                $item->badge_retensi = 'warning';

            } elseif ($hari < 365) {

                $bulan = floor($hari / 30);

                $item->status_retensi = $bulan.' Bulan Lagi';
                $item->badge_retensi = 'success';

            } else {

                $tahun = floor($hari / 365);

                $item->status_retensi = $tahun.' Tahun Lagi';
                $item->badge_retensi = 'success';

            }

            return $item;

        });

        return view(
            'dokumen.kategori',
            compact(
                'kategori',
                'dokumen'
            )
        );
    }

    public function create(Request $request)
    {
        $kategori = $request->kategori;

        return view(
            'dokumen.create',
            compact('kategori')
        );
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'judul_dokumen' => 'required',
            'kategori' => 'required',
            'file' => 'required|mimes:pdf,doc,docx,jpg,jpeg,png|max:4096',
        ]);

        $file = DocumentStorageService::storeUpload(
            $request->file('file')
        );

        DocumentStorageService::archive(
            $request->judul_dokumen,
            $request->kategori,
            $file,
            auth()->id(),
            $request->deskripsi
        );

        return redirect()
            ->route(
                'dokumen.kategori',
                urlencode($request->kategori)
            )
            ->with(
                'success',
                'Dokumen berhasil diupload.'
            );
    }

    public function edit(Dokumen $dokuman)
    {
        $this->checkAdmin();

        return view('dokumen.edit', compact('dokuman'));
    }

    public function update(Request $request, Dokumen $dokuman)
    {
        $this->checkAdmin();

        $request->validate([
            'judul_dokumen' => 'required',
            'kategori' => 'required',
            'file' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:4096',
        ]);

        DocumentStorageService::updateUpload(
            $dokuman,
            [
                'judul_dokumen' => $request->judul_dokumen,
                'kategori' => $request->kategori,
                'deskripsi' => $request->deskripsi,
            ],
            $request->file('file')
        );

        return redirect()
            ->route(
                'dokumen.kategori',
                urlencode($dokuman->kategori)
            )
            ->with(
                'success',
                'Dokumen berhasil diperbarui.'
            );
    }

    public function destroy(Dokumen $dokuman)
    {
        $this->checkAdmin();

        DocumentStorageService::deleteDocument($dokuman);
        $kategori = $dokuman->kategori;

        return redirect()
            ->route(
                'dokumen.kategori',
                urlencode($kategori)
            )
            ->with(
                'success',
                'Dokumen berhasil dihapus.'
            );
    }

    public function download(Dokumen $dokuman)
    {
        return DocumentStorageService::download($dokuman->file);
    }

    public function lihat(Dokumen $dokuman)
    {
        $path = storage_path('app/public/'.$dokuman->file);

        if (! file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->file($path);
    }
}
