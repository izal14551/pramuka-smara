@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        {{-- Header --}}
        <div class="card-header app-header d-flex justify-content-between align-items-center">

            <div>

                <h4 class="mb-1">
                    Edit Dokumentasi
                </h4>

                <small>
                    {{ $dokumentasi->kegiatan->nama_kegiatan }}
                </small>

            </div>

            <a
                href="{{ route('kegiatan.dokumentasi.index', $dokumentasi->kegiatan_id) }}"
                class="btn btn-secondary btn-app">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

        </div>

        <div class="card-body">

            {{-- Error --}}
            @if ($errors->any())

                <div class="alert alert-danger">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                    <strong>Terjadi Kesalahan!</strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form
                action="{{ route('kegiatan.dokumentasi.update', $dokumentasi->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Preview --}}
                    <div class="col-lg-5 mb-4">

                        <div class="card shadow-sm">

                            <div class="card-body text-center">

                                <img
                                    id="previewImage"
                                    src="{{ asset('storage/'.$dokumentasi->file) }}"
                                    class="img-fluid rounded"
                                    style="max-height:420px; object-fit:contain;">

                                <div class="mt-3">

                                    <small class="text-muted d-block">

                                        <i class="bi bi-image me-1"></i>

                                        Foto Saat Ini

                                    </small>

                                    <strong id="namaFile">

                                        {{ $dokumentasi->file }}

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        <i class="bi bi-clock-history me-1"></i>

                                        Terakhir diperbarui :

                                        {{ $dokumentasi->updated_at->format('d M Y H:i') }}

                                    </small>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Form --}}
                    <div class="col-lg-7">

                        <div class="mb-3">

                            <label class="form-label">

                                Judul Dokumentasi

                            </label>

                            <input
                                type="text"
                                name="judul_dokumentasi"
                                class="form-control"
                                value="{{ old('judul_dokumentasi', $dokumentasi->judul_dokumentasi) }}"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Deskripsi

                            </label>

                            <textarea
                                name="deskripsi"
                                rows="6"
                                class="form-control">{{ old('deskripsi', $dokumentasi->deskripsi) }}</textarea>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                <i class="bi bi-upload me-1"></i>

                                Ganti Foto (Opsional)

                            </label>

                            <input
                                type="file"
                                name="file"
                                id="previewFile"
                                class="form-control"
                                accept=".jpg,.jpeg,.png">

                            <small class="text-muted">

                                <i class="bi bi-info-circle me-1"></i>

                                Kosongkan apabila tidak ingin mengganti foto.

                            </small>

                        </div>

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-success btn-app">

                                <i class="bi bi-check-circle-fill"></i>

                                Simpan Perubahan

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

    input.addEventListener('change', function () {

        if (!this.files.length) return;

        const file = this.files[0];

        const reader = new FileReader();

        reader.onload = function (e) {

            preview.src = e.target.result;

        };

        reader.readAsDataURL(file);

        namaFile.innerHTML = file.name;

    });

});

</script>

@endsection