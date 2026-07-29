@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header">

    <div>

        <h4 class="mb-1">

            Edit Kegiatan

        </h4>

        <small>

            Perbarui data kegiatan Ambalan Pramuka

        </small>

    </div>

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

    <form action="{{ route('kegiatan.update', $kegiatan->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Nama Kegiatan
        </label>

        <input
            type="text"
            name="nama_kegiatan"
            class="form-control"
            value="{{ $kegiatan->nama_kegiatan }}"
            required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">
            Tanggal Kegiatan
        </label>

        <input
            type="date"
            name="tanggal_kegiatan"
            class="form-control"
            value="{{ $kegiatan->tanggal_kegiatan }}"
            required>

    </div>

</div>

        <div class="row">
        <div class="col-md-6 mb-3">

            <label class="form-label">
                Lokasi
            </label>

            <input type="text"
                   name="lokasi"
                   class="form-control"
                   value="{{ $kegiatan->lokasi }}">

        </div>
        

        <div class="col-md-6 mb-3">

            <label class="form-label">
                Status Kegiatan
            </label>

            <select name="status"
            class="form-select">

            <option value="Akan Datang"
                 {{ $kegiatan->status == 'Akan Datang' ? 'selected' : '' }}>

                Akan Datang

            </option>

            <option value="Berlangsung"
                {{ $kegiatan->status == 'Berlangsung' ? 'selected' : '' }}>

                Berlangsung

            </option>

            <option value="Selesai"
                {{ $kegiatan->status == 'Selesai' ? 'selected' : '' }}>

                Selesai

            </option>

            </select>
        </div>

</div>

        <div class="mb-3">

            <label class="form-label">
                Deskripsi
            </label>

            <textarea name="deskripsi"
                      rows="5"
                      class="form-control">{{ $kegiatan->deskripsi }}</textarea>

        </div>

        <div class="d-flex gap-2 mt-4">

    <button
        type="submit"
        class="btn btn-success btn-header">

        <i class="bi bi-check-circle-fill"></i>

        Update Kegiatan

    </button>
    <a href="{{ route('kegiatan.index') }}"
        class="btn btn-secondary btn-header">

            <i class="bi bi-arrow-left"></i>

            Kembali

    </a>

</div>

</form>

</div>

</div>

</div>

@endsection