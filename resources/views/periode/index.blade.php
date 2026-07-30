@extends('layouts.app')

@section('content')

<div class="container-fluid py-2">

    {{-- Main Container Card --}}
    <div class="card shadow-sm border-0 redesigned-card overflow-hidden">

        {{-- Hero Header --}}
        <div class="hero-header-gradient p-4 p-md-5 text-white position-relative">
            <div class="position-relative z-1 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
            
                    <h2 class="fw-bold mb-1 display-6">Manajemen Kepengurusan</h2>
                    <p class="text-white-50 mb-0 fs-6">Selesaikan periode kepengurusan saat ini, peroleh laporan PDF otomatis, dan bersiap untuk periode baru.</p>
                </div>
                <div class="hero-icon-box d-none d-md-flex align-items-center justify-content-center bg-white bg-opacity-10 rounded-4 p-3">
                    <i class="bi bi-calendar2-check-fill text-white fs-1"></i>
                </div>
            </div>
            {{-- Background decorative elements --}}
            <div class="hero-bg-circle-1"></div>
            <div class="hero-bg-circle-2"></div>
        </div>

        <div class="card-body p-3 p-md-4 p-lg-5">

          


            {{-- Live System Status Stats Grid --}}
            <div class="mb-5">
                <h5 class="fw-bold text-dark mb-3">
                    <i class="bi bi-bar-chart-line-fill text-success me-2"></i>Ringkasan Data Periode Saat Ini
                </h5>

                <div class="row g-3">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="stat-glass-card p-3 rounded-4 border bg-white shadow-sm d-flex align-items-center gap-3">
                            <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                <i class="bi bi-people-fill fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-semibold text-uppercase d-block" style="font-size: 11px;">Total Anggota</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ \App\Models\Anggota::count() }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="stat-glass-card p-3 rounded-4 border bg-white shadow-sm d-flex align-items-center gap-3">
                            <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                <i class="bi bi-diagram-3-fill fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-semibold text-uppercase d-block" style="font-size: 11px;">Total Pengurus</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ \App\Models\StrukturOrganisasi::count() }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="stat-glass-card p-3 rounded-4 border bg-white shadow-sm d-flex align-items-center gap-3">
                            <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                <i class="bi bi-heart-pulse-fill fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-semibold text-uppercase d-block" style="font-size: 11px;">Riwayat Kesehatan</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ \App\Models\Kesehatan::count() }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="stat-glass-card p-3 rounded-4 border bg-white shadow-sm d-flex align-items-center gap-3">
                            <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                <i class="bi bi-calendar-event-fill fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-semibold text-uppercase d-block" style="font-size: 11px;">Total Kegiatan</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ \App\Models\Kegiatan::count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Confirmation Box --}}
            <div class="action-callout-box p-4 rounded-4 border border-warning bg-warning bg-opacity-10">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="alert-icon-box bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Siap untuk Memulai Kepengurusan Periode Baru?</h6>
                            <p class="text-muted small mb-0" style="max-width: 650px;">
                                Pastikan seluruh kegiatan dan administrasi periode ini telah ditutup. Seluruh file PDF yang dihasilkan akan otomatis tersimpan di <strong>Arsip Dokumen</strong>.
                            </p>
                        </div>
                    </div>

                    <form id="formPeriode" method="POST" action="{{ route('periode.selesaikan') }}" class="m-0">
                        @csrf
                        <button type="button" class="btn btn-action-finish text-white fw-bold px-4 py-3 rounded-3 shadow-sm d-flex align-items-center gap-2" id="btnPeriode">
                            <i class="bi bi-archive-fill fs-5"></i>
                            <span>Selesaikan Kepengurusan</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
/* Hero Header Gradient Style */
.hero-header-gradient {
    background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 50%, #40916c 100%);
    border-radius: 12px 12px 0 0;
}
.hero-bg-circle-1 {
    position: absolute;
    top: -40px;
    right: -40px;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.06);
    border-radius: 50%;
    pointer-events: none;
}
.hero-bg-circle-2 {
    position: absolute;
    bottom: -60px;
    right: 120px;
    width: 140px;
    height: 140px;
    background: rgba(255, 255, 255, 0.04);
    border-radius: 50%;
    pointer-events: none;
}

/* Workflow Step Cards */
.workflow-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.workflow-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
}

/* Stat Glass Cards */
.stat-glass-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.stat-glass-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08) !important;
}

/* Custom Action Button */
.btn-action-finish {
    background: linear-gradient(135deg, #d90429 0%, #ef233c 100%);
    border: none;
    transition: all 0.25s ease;
}
.btn-action-finish:hover {
    background: linear-gradient(135deg, #b7021e 0%, #d90429 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(217, 4, 41, 0.35) !important;
}
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnPeriode = document.getElementById('btnPeriode');
    if (btnPeriode) {
        btnPeriode.addEventListener('click', function () {
            Swal.fire({
                icon: 'warning',
                title: 'Selesaikan Kepengurusan?',
                html: `
                    Sistem akan membuat PDF otomatis data Anggota, Struktur, Kesehatan, & Kegiatan.<br>
                    Dokumen akan disimpan di <strong>Arsip Dokumen</strong>, lalu data aktif akan dibersihkan.<br><br>
                    <span class="text-danger fw-bold">Tindakan ini tidak dapat dibatalkan!</span>
                `,
                showCancelButton: true,
                confirmButtonText: 'Ya, Selesaikan & Arsipkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d90429',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses Pengarsipan...',
                        text: 'Mohon tunggu sejenak, sistem sedang membuat dokumen PDF.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    document.getElementById('formPeriode').submit();
                }
            });
        });
    }
});
</script>
@endpush