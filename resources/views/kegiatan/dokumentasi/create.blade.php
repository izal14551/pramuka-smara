@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Upload Dokumentasi"
            subtitle="{{ $kegiatan->nama_kegiatan }}"
            icon="bi bi-cloud-upload-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.dokumentasi.index', $kegiatan->id) }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            <form action="{{ route('kegiatan.dokumentasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="kegiatan_id" value="{{ $kegiatan->id }}">

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="judul_dokumentasi"
                            label="Judul Dokumentasi"
                            placeholder="Contoh: Persami Hari Pertama - Api Unggun"
                            :value="old('judul_dokumentasi')"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="uploadFoto" class="form-label fw-semibold text-secondary">
                            Upload Foto <span class="text-danger">*</span>
                        </label>
                        <input
                            id="uploadFoto"
                            type="file"
                            name="file[]"
                            class="form-control @error('file') is-invalid @enderror @error('file.*') is-invalid @enderror"
                            multiple
                            accept=".jpg,.jpeg,.png"
                            required
                        >
                        <small class="text-muted d-block mt-1">Dapat memilih hingga 50 foto sekaligus (.jpg, .png).</small>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <x-shared.input
                            type="textarea"
                            name="deskripsi"
                            label="Deskripsi (Opsional)"
                            placeholder="Tuliskan catatan singkat tentang momen foto-foto ini..."
                            :rows="3"
                            :value="old('deskripsi')"
                        />
                    </div>
                </div>

                <hr class="my-4">

                {{-- Photo Preview Section --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold text-success mb-0">
                        <i class="bi bi-images me-2"></i>Preview Foto Dipilih
                    </h5>
                    <div class="d-flex gap-3">
                        <span class="badge bg-success px-3 py-2 fs-6" id="jumlahFoto">0 Foto Dipilih</span>
                        <span class="badge bg-secondary px-3 py-2 fs-6" id="totalUkuran">Total Ukuran: 0 MB</span>
                    </div>
                </div>

                <div id="previewGallery" class="row g-3">
                    <div class="col-12 text-center text-muted py-4 border rounded bg-light" id="emptyPreviewMsg">
                        <i class="bi bi-card-image fs-2 d-block mb-1"></i>
                        Pilih foto pada form di atas untuk menampilkan pratinjau.
                    </div>
                </div>

                {{-- Submit Buttons --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('kegiatan.dokumentasi.index', $kegiatan->id) }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button id="btnUpload" type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-cloud-upload-fill me-1"></i> Upload Dokumentasi
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('uploadFoto');
    const preview = document.getElementById('previewGallery');
    const jumlahFoto = document.getElementById('jumlahFoto');
    const totalUkuran = document.getElementById('totalUkuran');
    let selectedFiles = [];

    function renderPreview() {
        preview.innerHTML = '';
        let totalSize = 0;

        if (selectedFiles.length === 0) {
            preview.innerHTML = `
                <div class="col-12 text-center text-muted py-4 border rounded bg-light">
                    <i class="bi bi-card-image fs-2 d-block mb-1"></i>
                    Pilih foto pada form di atas untuk menampilkan pratinjau.
                </div>
            `;
            jumlahFoto.textContent = '0 Foto Dipilih';
            totalUkuran.textContent = 'Total Ukuran: 0 MB';
            return;
        }

        jumlahFoto.textContent = selectedFiles.length + ' Foto Dipilih';

        selectedFiles.forEach((file) => {
            totalSize += file.size;
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    const cardCol = document.createElement('div');
                    cardCol.className = 'col-12 col-sm-6 col-md-4 col-lg-3';
                    cardCol.innerHTML = `
                        <div class="card shadow-sm border-0 h-100 overflow-hidden">
                            <div class="bg-light text-center p-2" style="height: 160px;">
                                <img src="${e.target.result}" class="w-100 h-100 object-fit-contain rounded">
                            </div>
                            <div class="card-body p-2 text-center">
                                <small class="fw-bold d-block text-truncate text-dark mb-1" title="${file.name}">${file.name}</small>
                                <span class="badge bg-success mb-1" style="font-size: 10px;">${img.width} × ${img.height}px</span>
                                <small class="text-muted d-block" style="font-size: 11px;">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                            </div>
                        </div>
                    `;
                    preview.appendChild(cardCol);
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });

        totalUkuran.textContent = 'Total Ukuran: ' + (totalSize / 1024 / 1024).toFixed(2) + ' MB';
    }

    if (input) {
        input.addEventListener('change', function() {
            selectedFiles = Array.from(this.files);
            if (selectedFiles.length > 50) {
                alert('Maksimal 50 foto dalam satu kali upload.');
                input.value = '';
                selectedFiles = [];
                renderPreview();
                return;
            }
            renderPreview();
        });
    }
});
</script>

@endsection
