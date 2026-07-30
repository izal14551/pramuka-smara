@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card mb-4">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Detail Kegiatan"
            subtitle="{{ $kegiatan->nama_kegiatan }}"
            icon="bi bi-info-circle-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Detail Fields --}}
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <small class="text-muted d-block fw-medium mb-1">
                            <i class="bi bi-calendar-check me-1 text-success"></i>Nama Kegiatan
                        </small>
                        <span class="fw-bold text-dark fs-6 d-block">{{ $kegiatan->nama_kegiatan }}</span>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <small class="text-muted d-block fw-medium mb-1">
                            <i class="bi bi-clock-history me-1 text-success"></i>Tanggal Kegiatan
                        </small>
                        <span class="fw-bold text-dark fs-6 d-block">
                            {{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d-m-Y') }}
                        </span>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <small class="text-muted d-block fw-medium mb-1">
                            <i class="bi bi-geo-alt-fill me-1 text-success"></i>Lokasi
                        </small>
                        <span class="fw-bold text-dark fs-6 d-block">{{ $kegiatan->lokasi ?? '-' }}</span>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <small class="text-muted d-block fw-medium mb-1">
                            <i class="bi bi-flag-fill me-1 text-success"></i>Status Kegiatan
                        </small>
                        @if($kegiatan->status == 'Akan Datang')
                            <span class="badge bg-warning text-dark px-3 py-2 fs-6">Akan Datang</span>
                        @elseif($kegiatan->status == 'Berlangsung')
                            <span class="badge bg-primary px-3 py-2 fs-6">Berlangsung</span>
                        @else
                            <span class="badge bg-success px-3 py-2 fs-6">Selesai</span>
                        @endif
                    </div>
                </div>

                <div class="col-12">
                    <div class="p-3 bg-light rounded border">
                        <small class="text-muted d-block fw-medium mb-1">
                            <i class="bi bi-card-text me-1 text-success"></i>Deskripsi
                        </small>
                        <p class="mb-0 text-dark" style="white-space: pre-line;">{{ $kegiatan->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- Navigation Quick Action Cards --}}
            <h5 class="fw-bold text-success mb-3">
                <i class="bi bi-grid-fill me-2"></i>Menu Pengelolaan Kegiatan
            </h5>

            <div class="row g-3 g-md-4">
                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="{{ route('kegiatan.peserta', $kegiatan->id) }}" class="card shadow-sm border-0 text-decoration-none h-100 feature-hover-card">
                        <div class="card-body p-3 p-md-4 text-center">
                            <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                <i class="bi bi-people-fill fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Kelola Peserta</h6>
                            <small class="text-muted d-block">Melihat peserta & status kesehatan</small>
                        </div>
                    </a>
                </div>

                @if(auth()->user()->isAdmin())
                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="{{ route('kegiatan.absensi', $kegiatan->id) }}" class="card shadow-sm border-0 text-decoration-none h-100 feature-hover-card">
                            <div class="card-body p-3 p-md-4 text-center">
                                <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                    <i class="bi bi-clipboard-check-fill fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Absensi</h6>
                                <small class="text-muted d-block">Kelola kehadiran peserta</small>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="{{ route('kegiatan.dokumentasi.index', $kegiatan->id) }}" class="card shadow-sm border-0 text-decoration-none h-100 feature-hover-card">
                            <div class="card-body p-3 p-md-4 text-center">
                                <div class="icon-shape bg-info bg-opacity-10 text-info rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                    <i class="bi bi-camera-fill fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Dokumentasi</h6>
                                <small class="text-muted d-block">Upload & kelola foto kegiatan</small>
                            </div>
                        </a>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="{{ route('kegiatan.laporan', $kegiatan->id) }}" class="card shadow-sm border-0 text-decoration-none h-100 feature-hover-card">
                            <div class="card-body p-3 p-md-4 text-center">
                                <div class="icon-shape bg-danger bg-opacity-10 text-danger rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                    <i class="bi bi-file-earmark-pdf-fill fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Generate Laporan</h6>
                                <small class="text-muted d-block">Download laporan PDF lengkap</small>
                            </div>
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

<style>
.feature-hover-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-radius: 12px;
}
.feature-hover-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
}
</style>

@endsection