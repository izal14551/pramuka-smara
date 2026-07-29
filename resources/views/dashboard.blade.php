@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-wrapper">
<div class="container-fluid pt-2">

    {{-- =========================
        WELCOME CARD
    ========================== --}}
    <div class="card shadow-sm border-0 welcome-card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>

                    <h3 class="fw-bold mb-2">
                        Selamat Datang,
                        {{ $user->name }}
                    </h3>

                    <p class="text-muted mb-0">
                        Sistem Informasi Manajemen Ambalan Pramuka
                    </p>

                    <p class="text-muted mb-0">
                        Ambalan Soegarda - Lanjar
                        SMA Negeri 1 Padamara
                    </p>

                </div>

                <div class="text-end">

                    <span class="welcome-badge">

                        {{ ucfirst($user->role) }}

                    </span>

                    <div class="small text-muted mt-3">

                        {{ now()->translatedFormat('l, d F Y') }}

                    </div>

                </div>

            </div>

        </div>

    </div>

    @if($totalDokumenExpired > 0)

        <div class="alert alert-warning border-0 shadow-sm mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>

                    <h5 class="mb-1">
                        ⚠ Peringatan Retensi Arsip
                    </h5>

                    <p class="mb-0">
                        Terdapat
                        <strong>{{ $totalDokumenExpired }}</strong>
                        dokumen yang akan mencapai masa retensi dalam
                        <strong>30 hari</strong>.
                    </p>

                </div>

                <a href="{{ route('dokumen.expired') }}"
                class="btn btn-warning btn-header">

                    Lihat Daftar

                </a>

            </div>

        </div>

    @else

    <div class="alert alert-success border-0 shadow-sm mb-4">

        <strong>✓ Semua arsip masih dalam masa retensi.</strong>

    </div>

    @endif
    {{-- =========================
        STATISTIK
    ========================== --}}

    <div class="stats-grid">

        <div class="stat-card stat-green">

            <div class="stat-icon">
                👥
            </div>

            <p>Total Anggota</p>

            <h2>

                {{ $totalAnggota }}

            </h2>

            <small>

                Data anggota

            </small>

        </div>

        <div class="stat-card stat-red">

            <div class="stat-icon">
                📁
            </div>

            <p>Total Dokumen</p>

            <h2>

                {{ $totalDokumen }}

            </h2>

            <small>

                Arsip administrasi

            </small>

        </div>

        <div class="stat-card stat-gold">

            <div class="stat-icon">
                🏛
            </div>

            <p>Pengurus</p>

            <h2>

                {{ $totalPengurus }}

            </h2>

            <small>

                Struktur organisasi

            </small>

        </div>

        <div class="stat-card stat-blue">

            <div class="stat-icon">
                📅
            </div>

            <p>Kegiatan</p>

            <h2>

                {{ $totalKegiatan }}

            </h2>

            <small>

                Kegiatan tersimpan

            </small>

        </div>
                @if($isAdmin)

            <div class="stat-card stat-dark">

                <div class="stat-icon">
                    🩺
                </div>

                <p>Kesehatan</p>

                <h2>

                    {{ $totalKesehatan }}

                </h2>

                <small>

                    Riwayat kesehatan

                </small>

            </div>

            <div class="stat-card stat-green">

                <div class="stat-icon">
                    👤
                </div>

                <p>User</p>

                <h2>

                    {{ $totalUser }}

                </h2>

                <small>

                    Akun sistem

                </small>

            </div>

        @endif

    </div>

    {{-- =========================
        TABEL
    ========================== --}}

    <div class="row mt-4">

        {{-- =========================
            DOKUMEN TERBARU
        ========================== --}}

        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm border-0 dashboard-card h-100">

                <div class="card-header app-header d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-0">

                            📁 Dokumen Terbaru

                        </h5>

                        <small>

                            Lima dokumen terbaru

                        </small>

                    </div>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-success">

                                <tr>

                                    <th width="12%">
                                        No
                                    </th>

                                    <th>
                                        Judul Dokumen
                                    </th>

                                    <th width="30%">
                                        Tanggal
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($dokumenTerbaru as $dokumen)

                                    <tr>

                                        <td>

                                            {{ $loop->iteration }}

                                        </td>

                                        <td>

                                            {{ $dokumen->judul_dokumen }}

                                        </td>

                                        <td>

                                            {{ $dokumen->created_at->format('d-m-Y') }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="3" class="text-center">

                                            Belum ada dokumen.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>
        {{-- =========================
            KEGIATAN TERBARU
        ========================== --}}

        <div class="col-lg-6 mb-4">

            <div class="card shadow-sm border-0 dashboard-card h-100">

                <div class="card-header app-header d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-0">

                            📅 Kegiatan Terbaru

                        </h5>

                        <small>

                            Lima kegiatan terbaru

                        </small>

                    </div>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-success">

                                <tr>

                                    <th width="12%">
                                        No
                                    </th>

                                    <th>
                                        Nama Kegiatan
                                    </th>

                                    <th width="30%">
                                        Tanggal
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($kegiatanTerbaru as $kegiatan)

                                    <tr>

                                        <td>

                                            {{ $loop->iteration }}

                                        </td>

                                        <td>

                                            {{ $kegiatan->nama_kegiatan ?? $kegiatan->nama }}

                                        </td>

                                        <td>

                                            {{ optional($kegiatan->created_at)->format('d-m-Y') }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="3" class="text-center">

                                            Belum ada kegiatan.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>
@endsection