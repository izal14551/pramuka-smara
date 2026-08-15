<?php

use App\Http\Controllers\AbsensiKegiatanController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\DokumentasiKegiatanController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KesehatanController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StrukturOrganisasiController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    return redirect()->route('login');

});

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | KELOLA AKUN USER (CRUD) & BACKUP RECOVERY & TRASH BIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::resource(
            'kelola-akun',
            UserController::class
        );

        // BACKUP & RECOVERY
        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup/database', [BackupController::class, 'createDatabase'])->name('backup.database');
        Route::post('/backup/full', [BackupController::class, 'createFull'])->name('backup.full');
        Route::get('/backup/download/{filename}', [BackupController::class, 'download'])->name('backup.download');
        Route::post('/backup/restore', [BackupController::class, 'restore'])->name('backup.restore');
        Route::delete('/backup/{filename}', [BackupController::class, 'delete'])->name('backup.delete');

        // TONG SAMPAH (TRASH BIN)
        Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
        Route::get('/dokumen/trash', function () {
            return redirect()->route('trash.index', ['tab' => 'dokumen']);
        })->name('dokumen.trash');
        Route::post('/trash/{type}/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
        Route::delete('/trash/{type}/{id}/force-delete', [TrashController::class, 'forceDelete'])->name('trash.forceDelete');

        Route::get(
            '/periode',
            [PeriodeController::class, 'index']
        )->name('periode.index');

        Route::post(
            '/periode/selesaikan',
            [PeriodeController::class, 'selesaikan']
        )->name('periode.selesaikan');

    });
    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | DATA ANGGOTA
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/anggota/generate-pdf',
        [AnggotaController::class, 'generatePdf']
    )->name('anggota.generate.pdf');

    Route::resource(
        'anggota',
        AnggotaController::class
    );

    /*
    |--------------------------------------------------------------------------
    | ARSIP DOKUMEN
    |--------------------------------------------------------------------------
    */
    Route::get('/dokumen/expired', [DokumenController::class, 'expired'])
        ->name('dokumen.expired');

    Route::get('/dokumen/view/{dokuman}', [DokumenController::class, 'lihat'])
        ->name('dokumen.view');

    Route::get(
        '/dokumen/{dokuman}/download',
        [DokumenController::class, 'download']
    )->name('dokumen.download');

    Route::get(
        '/dokumen/kategori/{kategori}',
        [DokumenController::class, 'showKategori']
    )->name('dokumen.kategori');

    Route::resource(
        'dokumen',
        DokumenController::class
    );

    /*
    |--------------------------------------------------------------------------
    | KEGIATAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/kegiatan/{id}/detail',
        [KegiatanController::class, 'detail']
    )->name('kegiatan.detail');

    Route::get(
        '/kegiatan/{id}/generate-laporan',
        [KegiatanController::class, 'generateLaporan']
    )->name('kegiatan.generate.laporan');

    Route::get(
        '/kegiatan/{id}/peserta',
        [KegiatanController::class, 'peserta']
    )->name('kegiatan.peserta');

    Route::get(
        '/kegiatan/{kegiatan}/edit-peserta',
        [KegiatanController::class, 'editPeserta']
    )->name('kegiatan.edit-peserta');

    Route::put(
        '/kegiatan/{kegiatan}/update-peserta',
        [KegiatanController::class, 'updatePeserta']
    )->name('kegiatan.update-peserta');

    Route::get(
        '/kegiatan/{id}/laporan',
        [KegiatanController::class, 'generateLaporan']
    )->name('kegiatan.laporan');

    Route::get(
        '/kegiatan/generate-pdf',
        [KegiatanController::class, 'generatePdf']
    )->name('kegiatan.generate.pdf');

    Route::resource(
        'kegiatan',
        KegiatanController::class
    );

    /*
|--------------------------------------------------------------------------
| ABSENSI KEGIATAN
|--------------------------------------------------------------------------
*/

    Route::get(
        '/kegiatan/{id}/absensi',
        [AbsensiKegiatanController::class, 'create']
    )->name('kegiatan.absensi');

    Route::post(
        '/kegiatan/{id}/absensi',
        [AbsensiKegiatanController::class, 'store']
    )->name('kegiatan.absensi.store');

    /*
    |--------------------------------------------------------------------------
    | DOKUMENTASI KEGIATAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/kegiatan/{id}/dokumentasi',
        [DokumentasiKegiatanController::class, 'index']
    )->name('kegiatan.dokumentasi.index');

    Route::get(
        '/kegiatan/{id}/dokumentasi/create',
        [DokumentasiKegiatanController::class, 'create']
    )->name('kegiatan.dokumentasi.create');

    Route::post(
        '/kegiatan/dokumentasi/store',
        [DokumentasiKegiatanController::class, 'store']
    )->name('kegiatan.dokumentasi.store');

    Route::get(
        '/kegiatan/dokumentasi/{id}/edit',
        [DokumentasiKegiatanController::class, 'edit']
    )->name('kegiatan.dokumentasi.edit');

    Route::put(
        '/kegiatan/dokumentasi/{id}',
        [DokumentasiKegiatanController::class, 'update']
    )->name('kegiatan.dokumentasi.update');

    Route::get('/dokumentasi/{dokumentasi}/lihat', [DokumentasiKegiatanController::class, 'lihat'])
        ->name('kegiatan.dokumentasi.lihat');

    Route::delete(
        '/kegiatan/dokumentasi/{id}',
        [DokumentasiKegiatanController::class, 'destroy']
    )->name('kegiatan.dokumentasi.destroy');
    /*
    |--------------------------------------------------------------------------
    | RIWAYAT KESEHATAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/kesehatan/generate-pdf',
        [KesehatanController::class, 'generatePdf']
    )->name('kesehatan.generate.pdf');

    Route::resource(
        'kesehatan',
        KesehatanController::class
    );

    /*
    |--------------------------------------------------------------------------
    | STRUKTUR ORGANISASI
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/struktur-organisasi/generate-pdf',
        [StrukturOrganisasiController::class, 'generatePdf']
    )->name('struktur.generate.pdf');

    Route::resource(
        'struktur-organisasi',
        StrukturOrganisasiController::class
    );

});

require __DIR__.'/auth.php';
