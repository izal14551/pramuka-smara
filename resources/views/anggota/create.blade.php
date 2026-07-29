@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-0">

            Tambah Anggota

        </h4>

        <small>

            Input data anggota baru Ambalan Pramuka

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

    <form action="{{ route('anggota.store') }}"
          method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Nama Lengkap
                </label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       placeholder="Masukkan Nama Anggota"
                       value="{{ old('nama') }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    NIS
                </label>
                <input type="text"
                       name="nis"
                       class="form-control"
                       placeholder="Masukkan NIS"
                       value="{{ old('nis') }}">
            </div>

        </div>

        <div class="row">

            <div class="col-md-4 mb-3">
                <label class="form-label">
                    Kelas
                </label>
                <input type="text"
                       name="kelas"
                       class="form-control"
                       placeholder="Contoh : XI IPA 1"
                       value="{{ old('kelas') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">
                    Angkatan
                </label>
                <input type="text"
                       name="angkatan"
                       class="form-control"
                       placeholder="2026"
                       value="{{ old('angkatan') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">
                    Jenis Kelamin
                </label>
                <select name="jenis_kelamin"
                        class="form-select"
                        required>
                    <option value="">Pilih</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

        </div>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    No HP
                </label>
                <input type="text"
                       name="no_hp"
                       class="form-control"
                       placeholder="08xxxxxxxxxx"
                       value="{{ old('no_hp') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">
                    Status
                </label>
                <select name="status"
                        class="form-select"
                        required>

                    <option value="Aktif">Aktif</option>
                    <option value="Alumni">Alumni</option>
                    <option value="Purna">Purna</option>
                    <option value="Nonaktif">Nonaktif</option>

                </select>
            </div>

        </div>

        <div class="mb-3">
            <label class="form-label">
                Alamat
            </label>
            <textarea name="alamat"
                      rows="4"
                      class="form-control">{{ old('alamat') }}</textarea>
                      
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">

            <button
                type="submit"
                class="btn btn-success btn-app">

                <i class="bi bi-floppy-fill"></i>

                Simpan

            </button>

            <a href="{{ route('anggota.index') }}"
                class="btn btn-secondary btn-app">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

        </div>

    </form>

    </div>

</div>

</div>

@endsection