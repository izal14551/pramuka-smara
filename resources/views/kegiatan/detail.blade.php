@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    {{-- Header --}}
    <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-1">

            Detail Kegiatan

        </h4>

        <small>

            {{ $kegiatan->nama_kegiatan }}

        </small>

    </div>

    <a href="{{ route('kegiatan.index') }}"
        class="btn btn-secondary btn-app">

            <i class="bi bi-arrow-left"></i>

            Kembali

    </a>
</div>

<div class="card-body">

    {{-- Detail --}}
    <div class="row mb-4">

    <div class="col-md-6 mb-3">

        <label class="form-label fw-bold">

            Nama Kegiatan

        </label>

        <input
            type="text"
            class="form-control"
            value="{{ $kegiatan->nama_kegiatan }}"
            readonly>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label fw-bold">

            Tanggal

        </label>

        <input
            type="text"
            class="form-control"
            value="{{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d-m-Y') }}"
            readonly>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label fw-bold">

            Lokasi

        </label>

        <input
            type="text"
            class="form-control"
            value="{{ $kegiatan->lokasi }}"
            readonly>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label fw-bold">

            Status

        </label>

        <input
            type="text"
            class="form-control"
            value="{{ $kegiatan->status }}"
            readonly>

    </div>

    <div class="col-12">

        <label class="form-label fw-bold">

            Deskripsi

        </label>

        <textarea
            class="form-control"
            rows="4"
            readonly>{{ $kegiatan->deskripsi }}</textarea>

    </div>

</div>
    {{-- MENU GRID --}}
    <div class="row g-4">
        <div class="col-lg-6">

            <a
                href="{{ route('kegiatan.peserta', $kegiatan->id) }}"
                class="card shadow-sm border-0 text-decoration-none h-100">

                <div class="card-body">

                    <h5 class="text-success">

                        👥 Kelola Peserta

                    </h5>

                    <p class="text-muted mb-0">

                        Melihat peserta dan status kesehatan.

                    </p>

                </div>

            </a>

        </div>

        @if(auth()->user()->isAdmin())
            <div class="col-lg-6">

                <a href="{{ route('kegiatan.absensi', $kegiatan->id) }}"
                class="card shadow-sm border-0 text-decoration-none h-100">
                   <div class="card-body">
                        <h5 class="text-success">
                            📝 Absensi</h5>

                        <p class="text-muted mb-0">
                            Kelola kehadiran peserta kegiatan</p>
                    </div>

                </a>

            </div>
        @endif

        @if(auth()->user()->isAdmin())
            <div class="col-lg-6">

                <a
                    href="{{ route('kegiatan.dokumentasi.index', $kegiatan->id) }}"
                    class="card shadow-sm border-0 text-decoration-none h-100">

                    <div class="card-body">

                        <h5 class="text-success">

                            📸 Dokumentasi

                        </h5>

                        <p class="text-muted mb-0">

                            Upload foto kegiatan

                        </p>

                    </div>

                </a>

            </div>
        @endif

        @if(auth()->user()->isAdmin())
            <div class="col-lg-6">

                <a
                    href="{{ route('kegiatan.laporan', $kegiatan->id) }}"
                    class="card shadow-sm border-0 text-decoration-none h-100">

                    <div class="card-body">

                        <h5 class="text-success">

                            📄 Generate Laporan

                        </h5>

                        <p class="text-muted mb-0">

                            Buat laporan PDF lengkap kegiatan

                        </p>

                    </div>

                </a>

            </div>
        @endif

    </div>

</div>

</div>

@endsection