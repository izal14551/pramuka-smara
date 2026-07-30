@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Edit Dokumentasi"
            subtitle="{{ $dokumentasi->kegiatan->nama_kegiatan }}"
            icon="bi bi-pencil-square"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.dokumentasi.index', $dokumentasi->kegiatan_id) }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kegiatan.dokumentasi.update', $dokumentasi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    {{-- Image Preview Column --}}
                    <div class="col-12 col-lg-5">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body p-3 text-center d-flex flex-column justify-content-center align-items-center bg-light rounded">
                                <img
                                    id="previewImage"
                                    src="{{ asset('storage/'.$dokumentasi->file) }}"
                                    class="img-fluid rounded shadow-sm mb-3"
                                    style="max-height: 380px; object-fit: contain;"
                                    alt="Foto Dokumentasi"
                                >
                                <div>
                                    <small class="text-muted d-block fw-semibold mb-1">
                                        <i class="bi bi-image me-1"></i>Foto Saat Ini:
                                    </small>
                                    <strong id="namaFile" class="text-dark d-block text-break mb-1">{{ $dokumentasi->file }}</strong>
                                    <small class="text-muted" style="font-size: 11px;">
                                        <i class="bi bi-clock-history me-1"></i>Terakhir diperbarui: {{ $dokumentasi->updated_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Fields Column --}}
                    <div class="col-12 col-lg-7">
                        <div class="row g-3">
                            <div class="col-12">
                                <x-shared.input
                                    name="judul_dokumentasi"
                                    label="Judul Dokumentasi"
                                    :value="old('judul_dokumentasi', $dokumentasi->judul_dokumentasi)"
                                    :required="true"
                                />
                            </div>

                            <div class="col-12">
                                <x-shared.input
                                    type="textarea"
                                    name="deskripsi"
                                    label="Deskripsi Dokumentasi"
                                    :rows="5"
                                    :value="old('deskripsi', $dokumentasi->deskripsi)"
                                />
                            </div>

                            <div class="col-12">
                                <label for="previewFile" class="form-label fw-semibold text-secondary mb-1">
                                    <i class="bi bi-upload me-1"></i>Ganti Foto (Opsional)
                                </label>
                                <input
                                    type="file"
                                    name="file"
                                    id="previewFile"
                                    class="form-control @error('file') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png"
                                >
                                <small class="text-muted d-block mt-1">
                                    <i class="bi bi-info-circle me-1"></i>Biarkan kosong jika tidak ingin mengganti foto.
                                </small>
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('kegiatan.dokumentasi.index', $dokumentasi->kegiatan_id) }}" class="btn btn-secondary px-4 py-2">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-success px-4 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('previewFile');
    const preview = document.getElementById('previewImage');
    const namaFile = document.getElementById('namaFile');

    if (input) {
        input.addEventListener('change', function () {
            if (!this.files.length) return;
            const file = this.files[0];
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
            };

            reader.readAsDataURL(file);
            namaFile.textContent = file.name;
        });
    }
});
</script>

@endsection