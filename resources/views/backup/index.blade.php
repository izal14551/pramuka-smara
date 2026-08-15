@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Header Page --}}
        <x-shared.page-header
            title="Backup & Recovery System"
            subtitle="Pusat pengamanan data database dan pemulihan arsip Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-database-fill-gear"
        >
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- 1. ACTION CARDS (BACKUP & RESTORE) --}}
            <div class="row g-3 mb-4">
                {{-- Card 1: Backup Database Only --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 bg-light shadow-sm h-100 p-3" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-3 bg-primary text-white rounded-3">
                                <i class="bi bi-filetype-sql fs-3"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold text-dark">Backup Database (.sql)</h6>
                                <small class="text-muted">Export seluruh tabel & data MySQL</small>
                            </div>
                        </div>
                        <p class="text-muted small mb-3">Mengekspor query SQL lengkap untuk semua data anggota, kegiatan, arsip, dan riwayat kesehatan.</p>
                        <form action="{{ route('backup.database') }}" method="POST" class="mt-auto">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                <i class="bi bi-cloud-arrow-down-fill me-1"></i> Buat Backup Database
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Card 2: Backup Full System (ZIP) --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 bg-light shadow-sm h-100 p-3" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-3 bg-success text-white rounded-3">
                                <i class="bi bi-file-earmark-zip-fill fs-3"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold text-dark">Backup Full System (.zip)</h6>
                                <small class="text-muted">Database + Seluruh Lampiran Storage</small>
                            </div>
                        </div>
                        <p class="text-muted small mb-3">Mengemas file SQL database beserta seluruh file fisik dokumen PDF dan foto kegiatan ke file ZIP.</p>
                        <form action="{{ route('backup.full') }}" method="POST" class="mt-auto">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 fw-semibold">
                                <i class="bi bi-file-zip-fill me-1"></i> Buat Backup Full System
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Card 3: Upload & Restore --}}
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="card border-0 bg-light shadow-sm h-100 p-3" style="border-radius: 12px;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-3 bg-warning text-dark rounded-3">
                                <i class="bi bi-arrow-counterclockwise fs-3"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold text-dark">Restore / Pemulihan Data</h6>
                                <small class="text-muted">Upload file .sql / .zip untuk restore</small>
                            </div>
                        </div>
                        <p class="text-muted small mb-3">Mengunggah file backup dari komputer lokal untuk memulihkan seluruh data aplikasi.</p>
                        <button type="button" class="btn btn-warning w-100 fw-semibold mt-auto" data-bs-toggle="modal" data-bs-target="#restoreModal">
                            <i class="bi bi-upload me-1"></i> Upload & Restore Data
                        </button>
                    </div>
                </div>
            </div>

            {{-- 2. RIWAYAT FILE BACKUP DI SERVER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="bi bi-folder-symlink-fill me-2 text-primary"></i>Daftar File Backup di Server
                </h5>
                <span class="badge bg-secondary px-3 py-2">Total: {{ count($backups) }} File</span>
            </div>

            <x-shared.table :headers="[
                ['label' => 'No', 'class' => 'text-center text-nowrap', 'style' => 'width: 50px;'],
                ['label' => 'Nama File Backup', 'class' => 'text-start text-nowrap', 'style' => 'width: 250px; min-width: 200px;'],
                ['label' => 'Tipe Backup', 'class' => 'text-center text-nowrap', 'style' => 'width: 170px;'],
                ['label' => 'Ukuran File', 'class' => 'text-center text-nowrap', 'style' => 'width: 110px;'],
                ['label' => 'Waktu Pembuatan', 'class' => 'text-center text-nowrap', 'style' => 'width: 170px;'],
                ['label' => 'Aksi', 'class' => 'text-center text-nowrap', 'style' => 'width: 220px;'],
            ]" minWidth="880px">
                @forelse($backups as $index => $item)
                    <tr>
                        <td class="text-center text-muted fw-bold text-nowrap">{{ $index + 1 }}</td>
                        <td class="fw-semibold text-dark">
                            <div class="d-flex align-items-start gap-2">
                                @if(str_contains($item['type'], 'Zip') || str_contains($item['type'], 'Full'))
                                    <i class="bi bi-file-earmark-zip text-success fs-5 flex-shrink-0 mt-1"></i>
                                @else
                                    <i class="bi bi-filetype-sql text-primary fs-5 flex-shrink-0 mt-1"></i>
                                @endif
                                <span style="word-break: break-all; overflow-wrap: anywhere; white-space: normal; display: block;">{{ $item['filename'] }}</span>
                            </div>
                        </td>
                        <td class="text-center text-nowrap">
                            @if(str_contains($item['type'], 'Auto Snapshot'))
                                <span class="badge bg-info text-dark text-nowrap px-2 py-1">
                                    <i class="bi bi-shield-check me-1"></i> {{ $item['type'] }}
                                </span>
                            @elseif(str_contains($item['type'], 'Full'))
                                <span class="badge bg-success text-nowrap px-2 py-1">
                                    <i class="bi bi-archive-fill me-1"></i> {{ $item['type'] }}
                                </span>
                            @else
                                <span class="badge bg-primary text-nowrap px-2 py-1">
                                    <i class="bi bi-database me-1"></i> {{ $item['type'] }}
                                </span>
                            @endif
                        </td>
                        <td class="text-center text-muted fw-bold text-nowrap">{{ $item['size'] }}</td>
                        <td class="text-center text-muted small text-nowrap">{{ $item['created_at'] }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-flex justify-content-center align-items-center gap-1 text-nowrap">
                                {{-- Download --}}
                                <a href="{{ route('backup.download', $item['filename']) }}" class="btn btn-sm btn-outline-primary fw-semibold px-2 py-1" title="Download File">
                                    <i class="bi bi-download me-1"></i> Unduh
                                </a>

                                {{-- Restore File from Server --}}
                                <button type="button" class="btn btn-sm btn-outline-warning btn-restore-server fw-semibold px-2 py-1" data-filename="{{ $item['filename'] }}" title="Restore file ini">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                </button>

                                {{-- Delete --}}
                                <form action="{{ route('backup.delete', $item['filename']) }}" method="POST" class="d-inline mb-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-delete px-2 py-1" title="Hapus File">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada file backup tersimpan di server.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

{{-- MODAL UPLOAD & RESTORE --}}
<div class="modal fade" id="restoreModal" tabindex="-1" aria-labelledby="restoreModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="restoreModalLabel">
                    <i class="bi bi-shield-exclamation me-2"></i> Form Pemulihan Data (Restore)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('backup.restore') }}" method="POST" enctype="multipart/form-data" id="restoreForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 shadow-sm small mb-3">
                        <i class="bi bi-info-circle-fill me-1 fs-6"></i>
                        <strong>Auto-Snapshot Aktif:</strong> Sebelum data ditimpa, sistem akan secara otomatis membuat backup cadangan dari kondisi database saat ini.
                    </div>

                    <input type="hidden" name="selected_filename" id="selectedFilenameInput" value="">

                    <div id="fileUploadContainer" class="mb-3">
                        <label for="backup_file" class="form-label fw-bold">Pilih File Backup (.sql atau .zip)</label>
                        <input class="form-control" type="file" id="backup_file" name="backup_file" accept=".sql,.zip">
                        <div class="form-text">Maksimum ukuran file: 100 MB.</div>
                    </div>

                    <div id="selectedFileNotice" class="alert alert-warning border-0 small d-none">
                        <strong>File yang akan di-restore dari server:</strong><br>
                        <span id="selectedFileNameDisplay" class="fw-bold font-monospace"></span>
                        <button type="button" class="btn btn-sm btn-link text-decoration-none text-danger p-0 ms-2" id="clearSelectedFile">
                            [Ganti ke Upload Manual]
                        </button>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold text-danger">Konfirmasi Password Admin <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password akun Admin Anda">
                        <div class="form-text text-muted">Password diperlukan untuk mengonfirmasi tindakan penting ini.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Jalankan Restore
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const restoreModalElement = document.getElementById('restoreModal');
        const restoreModal = new bootstrap.Modal(restoreModalElement);
        const selectedFilenameInput = document.getElementById('selectedFilenameInput');
        const selectedFileNotice = document.getElementById('selectedFileNotice');
        const selectedFileNameDisplay = document.getElementById('selectedFileNameDisplay');
        const fileUploadContainer = document.getElementById('fileUploadContainer');
        const clearSelectedFileBtn = document.getElementById('clearSelectedFile');
        const backupFileInput = document.getElementById('backup_file');

        // Restore file from Server list
        document.querySelectorAll('.btn-restore-server').forEach(button => {
            button.addEventListener('click', function () {
                const filename = this.getAttribute('data-filename');
                selectedFilenameInput.value = filename;
                selectedFileNameDisplay.textContent = filename;

                selectedFileNotice.classList.remove('d-none');
                fileUploadContainer.classList.add('d-none');
                backupFileInput.value = '';

                restoreModal.show();
            });
        });

        // Switch back to manual file upload
        clearSelectedFileBtn.addEventListener('click', function () {
            selectedFilenameInput.value = '';
            selectedFileNotice.classList.add('d-none');
            fileUploadContainer.classList.remove('d-none');
        });
    });
</script>

@endsection
