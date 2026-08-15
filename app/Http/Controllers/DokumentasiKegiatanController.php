<?php

namespace App\Http\Controllers;

use App\Models\DokumentasiKegiatan;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumentasiKegiatanController extends Controller
{
    private function simpanGambar($foto)
    {
        $namaFile = Str::uuid().'.'.$foto->getClientOriginalExtension();

        return $foto->storeAs(
            'dokumentasi-kegiatan',
            $namaFile,
            'public'
        );
    }

    /**
     * Menampilkan seluruh dokumentasi suatu kegiatan.
     */
    public function index($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $dokumentasi = DokumentasiKegiatan::where('kegiatan_id', $id)
            ->latest()
            ->get();

        return view(
            'kegiatan.dokumentasi.index',
            compact('kegiatan', 'dokumentasi')
        );
    }

    /**
     * Form upload dokumentasi.
     */
    public function create($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        return view(
            'kegiatan.dokumentasi.create',
            compact('kegiatan')
        );
    }

    /**
     * Simpan multi upload dokumentasi.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kegiatan_id' => 'required|exists:kegiatans,id',
            'judul_dokumentasi' => 'required|string|max:255',
            'file' => 'required|array|min:1',
            'file.*' => 'mimes:jpg,jpeg,png|max:4096',
            'deskripsi' => 'nullable|string',
        ]);

        foreach ($request->file('file') as $foto) {

            $path = $this->simpanGambar($foto);

            DokumentasiKegiatan::create([
                'kegiatan_id' => $request->kegiatan_id,
                'judul_dokumentasi' => $request->judul_dokumentasi,
                'jenis_dokumentasi' => 'Foto Kegiatan',
                'file' => $path,
                'deskripsi' => $request->deskripsi,
            ]);

        }

        return redirect()
            ->route(
                'kegiatan.dokumentasi.index',
                $request->kegiatan_id
            )
            ->with(
                'success',
                'Dokumentasi berhasil diupload.'
            );
    }

    public function edit($id)
    {
        $dokumentasi = DokumentasiKegiatan::findOrFail($id);

        return view(
            'kegiatan.dokumentasi.edit',
            compact('dokumentasi')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_dokumentasi' => 'required|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $dokumentasi = DokumentasiKegiatan::findOrFail($id);

        if ($request->hasFile('file')) {

            Storage::disk('public')->delete(
                $dokumentasi->file
            );
            $path = $this->simpanGambar(
                $request->file('file')
            );

            $dokumentasi->file = $path;
        }

        $dokumentasi->judul_dokumentasi = $request->judul_dokumentasi;
        $dokumentasi->deskripsi = $request->deskripsi;

        $dokumentasi->save();

        return redirect()
            ->route(
                'kegiatan.dokumentasi.index',
                $dokumentasi->kegiatan_id
            )
            ->with(
                'success',
                'Dokumentasi berhasil diperbarui.'
            );
    }

    /**
     * Hapus dokumentasi.
     */
    public function destroy($id)
    {
        $dokumentasi = DokumentasiKegiatan::findOrFail($id);

        Storage::disk('public')->delete(
            $dokumentasi->file
        );

        $kegiatanId = $dokumentasi->kegiatan_id;

        $dokumentasi->delete();

        return redirect()
            ->route(
                'kegiatan.dokumentasi.index',
                $kegiatanId
            )
            ->with(
                'success',
                'Dokumentasi berhasil dihapus.'
            );
    }

    public function lihat(DokumentasiKegiatan $dokumentasi)
    {
        $path = storage_path('app/public/'.$dokumentasi->file);

        if (! file_exists($path)) {
            abort(404, 'Gambar tidak ditemukan.');
        }

        return response()->file($path);
    }
}
