<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Dokumen;
use App\Models\Kegiatan;
use App\Models\Kesehatan;
use App\Models\StrukturOrganisasi;
use App\Models\User;
use App\Services\DocumentStorageService;
use Exception;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403, 'Anda tidak memiliki hak akses.');
    }

    private function getModelMap(): array
    {
        return [
            'anggota' => Anggota::class,
            'dokumen' => Dokumen::class,
            'kegiatan' => Kegiatan::class,
            'user' => User::class,
            'kesehatan' => Kesehatan::class,
            'struktur' => StrukturOrganisasi::class,
        ];
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $activeTab = $request->get('tab', 'anggota');

        $trashedData = [
            'anggota' => Anggota::onlyTrashed()->latest('deleted_at')->get(),
            'dokumen' => Dokumen::onlyTrashed()->latest('deleted_at')->get(),
            'kegiatan' => Kegiatan::onlyTrashed()->latest('deleted_at')->get(),
            'user' => User::onlyTrashed()->latest('deleted_at')->get(),
            'kesehatan' => Kesehatan::onlyTrashed()->with('anggota')->latest('deleted_at')->get(),
            'struktur' => StrukturOrganisasi::onlyTrashed()->with('anggota')->latest('deleted_at')->get(),
        ];

        $counts = array_map(fn ($collection) => $collection->count(), $trashedData);
        $totalCount = array_sum($counts);

        return view('trash.index', compact('trashedData', 'activeTab', 'counts', 'totalCount'));
    }

    public function restore(string $type, int $id)
    {
        $this->checkAdmin();

        $map = $this->getModelMap();
        if (! isset($map[$type])) {
            return redirect()->back()->with('error', 'Kategori data tidak valid.');
        }

        try {
            $modelClass = $map[$type];
            $item = $modelClass::onlyTrashed()->findOrFail($id);

            $detailName = match ($type) {
                'anggota' => "Anggota \"{$item->nama}\" (NIS: {$item->nis}, Kelas: {$item->kelas})",
                'dokumen' => "Dokumen Arsip \"{$item->judul_dokumen}\" (Kategori: {$item->kategori})",
                'kegiatan' => "Kegiatan \"{$item->nama_kegiatan}\"",
                'user' => "Akun User \"{$item->name}\" ({$item->email})",
                'kesehatan' => 'Riwayat Kesehatan milik "'.($item->anggota->nama ?? 'Anggota').'"',
                'struktur' => "Jabatan \"{$item->jabatan}\" (".($item->anggota->nama ?? 'Anggota').')',
                default => 'Data',
            };

            $item->restore();

            return redirect()->back()->with('restore_single', [
                'type' => ucfirst($type),
                'detail' => $detailName,
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memulihkan data: '.$e->getMessage());
        }
    }

    public function forceDelete(string $type, int $id)
    {
        $this->checkAdmin();

        $map = $this->getModelMap();
        if (! isset($map[$type])) {
            return redirect()->back()->with('error', 'Kategori data tidak valid.');
        }

        try {
            $modelClass = $map[$type];
            $item = $modelClass::onlyTrashed()->findOrFail($id);

            // Jika dokumen/file fisik ada, hapus dari storage jika perlu
            if (isset($item->file) && ! empty($item->file)) {
                DocumentStorageService::deleteFile($item->file);
            }

            $item->forceDelete();

            return redirect()->back()->with('success', 'Data berhasil dihapus secara permanen.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data secara permanen: '.$e->getMessage());
        }
    }
}
