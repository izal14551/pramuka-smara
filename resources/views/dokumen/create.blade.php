@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Upload Dokumen"
            subtitle="Upload arsip dokumen Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-cloud-upload-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('dokumen.index') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="judul_dokumen"
                            label="Judul Dokumen"
                            placeholder="Masukkan judul dokumen"
                            :value="old('judul_dokumen')"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="kategori" class="form-label fw-semibold text-secondary">
                            Kategori Dokumen <span class="text-danger">*</span>
                        </label>
                        @if(isset($kategori) && $kategori)
                            <input type="text" class="form-control" value="{{ $kategori }}" readonly>
                            <input type="hidden" name="kategori" value="{{ $kategori }}">
                        @else
                            <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach(['Struktur Organisasi', 'Data Anggota', 'Riwayat Kesehatan', 'Administrasi Umum', 'Adat Ambalan', 'Proposal', 'Absensi', 'Program Kerja', 'SK', 'Sertifikat', 'Laporan Kegiatan'] as $item)
                                    <option value="{{ $item }}" {{ old('kategori') == $item ? 'selected' : '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    <div class="col-12">
                        <label for="file" class="form-label fw-semibold text-secondary">
                            Upload File <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                        <small class="text-muted d-block mt-1">Format yang didukung: PDF, DOC, DOCX, JPG, JPEG, PNG (Maksimal 4 MB).</small>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <x-shared.input
                            type="textarea"
                            name="deskripsi"
                            label="Deskripsi Dokumen (Opsional)"
                            placeholder="Masukkan rincian atau catatan singkat mengenai dokumen..."
                            :rows="4"
                            :value="old('deskripsi')"
                        />
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('dokumen.index') }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Dokumen
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
