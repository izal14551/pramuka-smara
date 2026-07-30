@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        <x-shared.page-header
            title="Upload Dokumentasi Kegiatan"
            subtitle="{{ $kegiatan->nama_kegiatan }}"
            icon="bi bi-cloud-upload-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kegiatan.upload-dokumentasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="judul_dokumentasi"
                            label="Judul Dokumentasi"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold text-secondary">Foto Kegiatan <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" required accept=".jpg,.jpeg,.png">
                    </div>

                    <div class="col-12">
                        <x-shared.input
                            type="textarea"
                            name="deskripsi"
                            label="Deskripsi"
                            :rows="4"
                        />
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-cloud-upload-fill me-1"></i> Upload Dokumentasi
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection