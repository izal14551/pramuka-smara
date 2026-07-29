@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-1">

            Edit Dokumen

        </h4>

        <small>

            Perbarui informasi dokumen Ambalan Pramuka

        </small>

    </div>

    <a
        href="{{ route('dokumen.kategori', urlencode($dokuman->kategori)) }}"
        class="btn btn-secondary btn-app">

        <i class="bi bi-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="card-body">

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

    <form action="{{ route('dokumen.update',$dokuman->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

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
                       value="{{ old('judul_dokumen',$dokuman->judul_dokumen) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">

                    <i class="bi bi-folder2-open me-1"></i>

                    Kategori Dokumen

                    <span class="text-danger">*</span>

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $dokuman->kategori }}"
                    readonly>

                <input
                    type="hidden"
                    name="kategori"
                    value="{{ $dokuman->kategori }}">

            </div>

            <div class="col-12 mb-3">
                <label class="form-label">

                    <i class="bi bi-paperclip me-1"></i>

                    Ganti File

                </label>
                <input type="file"
                       name="file"
                       class="form-control"
                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">

                <small class="text-muted">

                    <i class="bi bi-info-circle me-1"></i>

                    Kosongkan apabila tidak ingin mengganti file.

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
                          placeholder="Masukkan deskripsi dokumen">{{ old('deskripsi',$dokuman->deskripsi) }}</textarea>
            </div>

        </div>

        <div class="d-flex gap-2 mt-4">

            <button
                type="submit"
                class="btn btn-success btn-app">

                <i class="bi bi-check-circle-fill"></i>

                Update Dokumen

            </button>


        </div>

    </form>

    </form>

    </div>

    </div>

</div>

@endsection
