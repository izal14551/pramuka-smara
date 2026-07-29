@extends('layouts.app')

@section('content')

<div class="panel">

    <div class="panel-header">

        <div>

            <h3>
                Upload Dokumentasi Kegiatan
            </h3>

            <p>
                {{ $kegiatan->nama_kegiatan }}
            </p>

        </div>

        <a href="{{ route('kegiatan.detail', $kegiatan->id) }}"
            class="btn-secondary">

            ← Kembali

        </a>

    </div>

    <form action="{{ route('kegiatan.upload-dokumentasi.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <input type="hidden"
               name="kegiatan_id"
               value="{{ $kegiatan->id }}">

        <div class="mb-3">

            <label>
                Judul Dokumentasi
            </label>

            <input type="text"
                   name="judul_dokumentasi"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>
                Foto Kegiatan
            </label>

            <input type="file"
                   name="file"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>
                Deskripsi
            </label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="5"></textarea>

        </div>

        <button type="submit"
                class="btn-submit">

            Upload Dokumentasi

        </button>

    </form>

</div>

@endsection