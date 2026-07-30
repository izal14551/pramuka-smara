@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Edit Dokumen"
            subtitle="Perbarui informasi dokumen Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-pencil-square"
        >
            <x-slot:actionSlot>
                <a href="{{ route('dokumen.kategori', urlencode($dokuman->kategori)) }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('dokumen.update', $dokuman->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="judul_dokumen"
                            label="Judul Dokumen"
                            :value="old('judul_dokumen', $dokuman->judul_dokumen)"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="kategori" class="form-label fw-semibold text-secondary">Kategori Dokumen</label>
                        <input type="text" class="form-control" value="{{ $dokuman->kategori }}" readonly>
                        <input type="hidden" name="kategori" value="{{ $dokuman->kategori }}">
                    </div>

                    <div class="col-12">
                        <label for="file" class="form-label fw-semibold text-secondary">
                            Ganti File (Opsional)
                        </label>
                        <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="text-muted d-block mt-1">
                            <i class="bi bi-info-circle me-1"></i>Kosongkan jika tidak ingin mengganti file.
                        </small>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <x-shared.input
                            type="textarea"
                            name="deskripsi"
                            label="Deskripsi Dokumen"
                            :rows="4"
                            :value="old('deskripsi', $dokuman->deskripsi)"
                        />
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('dokumen.kategori', urlencode($dokuman->kategori)) }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Update Dokumen
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
