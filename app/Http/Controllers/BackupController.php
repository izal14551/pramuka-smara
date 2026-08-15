<?php

namespace App\Http\Controllers;

use App\Services\BackupService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class BackupController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403, 'Anda tidak memiliki hak akses.');
    }

    public function index(BackupService $backupService)
    {
        $this->checkAdmin();

        $backups = $backupService->getBackupsList();

        return view('backup.index', compact('backups'));
    }

    public function createDatabase(BackupService $backupService)
    {
        $this->checkAdmin();

        try {
            $filename = $backupService->createDatabaseBackup();

            return redirect()->back()->with('success', "Backup database berhasil dibuat: {$filename}");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat backup database: '.$e->getMessage());
        }
    }

    public function createFull(BackupService $backupService)
    {
        $this->checkAdmin();

        try {
            $filename = $backupService->createFullBackup();

            return redirect()->back()->with('success', "Backup full system berhasil dibuat: {$filename}");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat backup full system: '.$e->getMessage());
        }
    }

    public function download(string $filename)
    {
        $this->checkAdmin();

        $filePath = BackupService::getBackupDir().DIRECTORY_SEPARATOR.$filename;

        if (! File::exists($filePath)) {
            return redirect()->back()->with('error', 'File backup tidak ditemukan.');
        }

        return response()->download($filePath);
    }

    public function restore(Request $request, BackupService $backupService)
    {
        $this->checkAdmin();

        $request->validate([
            'password' => 'required|string',
            'backup_file' => [
                'nullable',
                'file',
                'max:102400',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $ext = strtolower($value->getClientOriginalExtension());
                        if (! in_array($ext, ['sql', 'zip'])) {
                            $fail('File backup yang diunggah harus ber-ekstensi .sql atau .zip.');
                        }
                    }
                },
            ],
            'selected_filename' => 'nullable|string',
        ]);

        // Verifikasi Password Admin
        if (! Hash::check($request->password, auth()->user()->password)) {
            return redirect()->back()->with('error', 'Password Admin yang Anda masukkan salah. Proses restore dibatalkan.');
        }

        try {
            $restorePath = null;

            if ($request->hasFile('backup_file')) {
                // Save uploaded file temporarily to backup directory
                $file = $request->file('backup_file');
                $tempName = 'upload-restore-'.time().'.'.$file->getClientOriginalExtension();
                $file->move(BackupService::getBackupDir(), $tempName);
                $restorePath = BackupService::getBackupDir().DIRECTORY_SEPARATOR.$tempName;
            } elseif ($request->filled('selected_filename')) {
                $restorePath = BackupService::getBackupDir().DIRECTORY_SEPARATOR.$request->selected_filename;
            } else {
                return redirect()->back()->with('error', 'Harap pilih file dari server atau unggah file backup baru.');
            }

            $summary = $backupService->restoreBackup($restorePath);

            return redirect()->back()->with('restore_report', $summary);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memulihkan data: '.$e->getMessage());
        }
    }

    public function delete(string $filename, BackupService $backupService)
    {
        $this->checkAdmin();

        try {
            $backupService->deleteBackup($filename);

            return redirect()->back()->with('success', "File backup '{$filename}' berhasil dihapus.");
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus file backup: '.$e->getMessage());
        }
    }
}
