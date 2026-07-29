@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-1">

            Upload Dokumen

        </h4>

        <small>

            Upload arsip dokumen Ambalan Pramuka

        </small>

    </div>

    <a
        href="{{ route('dokumen.index') }}"
        class="btn btn-secondary btn-app">

        <i class="bi bi-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="card-body">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dokumen.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">

                    <i class="bi bi-card-text me-1"></i>

                    Judul Dokumen

                    <span class="text-danger">*</span>

                </label>
                <input type="text"
                       name="judul_dokumen"
                       class="form-control"
                       value="{{ old('judul_dokumen') }}"
                       placeholder="Masukkan judul dokumen"
                       required>
            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">

                    <i class="bi bi-folder2-open me-1"></i>

                    Kategori Dokumen

                    <span class="text-danger">*</span>

                </label>

                @if(isset($kategori) && $kategori)

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $kategori }}"
                        readonly>

                    <input
                        type="hidden"
                        name="kategori"
                        value="{{ $kategori }}">

                @else

                    <select
                        name="kategori"
                        class="form-select"
                        required>

                        <option value="">

                            -- Pilih Kategori --

                        </option>

                        @foreach([

                            'Struktur Organisasi',
                            'Data Anggota',
                            'Riwayat Kesehatan',
                            'Administrasi Umum',
                            'Proposal',
                            'Laporan Kegiatan',
                            'Dokumentasi'

                        ] as $item)

                            <option
                                value="{{ $item }}"
                                {{ old('kategori') == $item ? 'selected' : '' }}>

                                {{ $item }}

                            </option>

                        @endforeach

                    </select>

                @endif

            </div>

            <div class="col-12 mb-3">
                <label class="form-label">

                    <i class="bi bi-paperclip me-1"></i>

                    Upload File

                    <span class="text-danger">*</span>

                </label>
                <input type="file"
                       name="file"
                       class="form-control"
                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                       required>

                <small class="text-muted">
                    Format: PDF, DOC, DOCX, JPG, JPEG, PNG (Maksimal 4 MB)
                </small>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">

                    <i class="bi bi-text-paragraph me-1"></i>

                    Deskripsi

                </label>

                <textarea name="deskripsi"
                          rows="5"
                          class="form-control"
                          placeholder="Masukkan deskripsi dokumen (opsional)">{{ old('deskripsi') }}</textarea>
            </div>

        </div>

       <div class="mt-4">

    <button
        type="submit"
        class="btn btn-success btn-app">

        <i class="bi bi-floppy-fill"></i>

        Simpan Dokumen

    </button>

</div>

    
    </form>

    </div>

    </div>

</div>

@endsection
