@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-0">

            Tambah Struktur Organisasi

        </h4>

        <small>

            Tambahkan data kepengurusan Ambalan Pramuka

        </small>

    </div>

</div>

<div class="card-body">

    @if ($errors->any())

        <div class="alert alert-danger mb-4">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('struktur-organisasi.store') }}"
          method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">

                    Nama Anggota

                </label>

                <select name="anggota_id"
                        class="form-select"
                        required>

                    <option value="">

                        -- Pilih Anggota --

                    </option>

                    @foreach($anggota as $item)

                        <option value="{{ $item->id }}"
                            {{ old('anggota_id') == $item->id ? 'selected' : '' }}>

                            {{ $item->nama }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">

                    Jabatan

                </label>

                <select name="jabatan"
                        class="form-select"
                        required>

                    <option value="">

                        -- Pilih Jabatan --

                    </option>

                    @foreach($jabatan as $item)

                        <option value="{{ $item }}"
                            {{ old('jabatan') == $item ? 'selected' : '' }}>

                            {{ $item }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6 mb-4">

                <label class="form-label">

                    Periode Kepengurusan

                </label>

                <input
                    type="text"
                    name="periode"
                    class="form-control"
                    placeholder="Contoh : 2026/2027"
                    value="{{ old('periode') }}"
                    required>

            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">

            <button
                type="submit"
                class="btn btn-success btn-app">

                <i class="bi bi-floppy-fill"></i>

                Simpan

            </button>

            <a href="{{ route('struktur-organisasi.index') }}"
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