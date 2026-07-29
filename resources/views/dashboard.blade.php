@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-wrapper">
    <div class="container-fluid pt-2">

        {{-- Welcome Banner Widget --}}
        <x-shared.welcome-banner
            :user-name="$user->name"
            :user-role="$user->role"
        />

        {{-- Retention Warning Alert Widget --}}
        @if($totalDokumenExpired > 0)
            <x-shared.alert-banner
                variant="warning"
                title="⚠ Peringatan Retensi Arsip"
                :action-url="route('dokumen.expired')"
                action-text="Lihat Daftar"
            >
                Terdapat <strong>{{ $totalDokumenExpired }}</strong> dokumen yang akan mencapai masa retensi dalam <strong>30 hari</strong>.
            </x-shared.alert-banner>
        @else
            <x-shared.alert-banner variant="success">
                <strong>✓ Semua arsip masih dalam masa retensi.</strong>
            </x-shared.alert-banner>
        @endif

        {{-- Statistics Counters Grid --}}
        <div class="stats-grid">
            <x-shared.stat-card
                icon="bi bi-people-fill"
                label="Total Anggota"
                :value="$totalAnggota"
                subtext="Data anggota"
                variant="green"
            />

            <x-shared.stat-card
                icon="bi bi-folder-fill"
                label="Total Dokumen"
                :value="$totalDokumen"
                subtext="Arsip administrasi"
                variant="red"
            />

            <x-shared.stat-card
                icon="bi bi-diagram-3-fill"
                label="Pengurus"
                :value="$totalPengurus"
                subtext="Struktur organisasi"
                variant="gold"
            />

            <x-shared.stat-card
                icon="bi bi-calendar-event-fill"
                label="Kegiatan"
                :value="$totalKegiatan"
                subtext="Kegiatan tersimpan"
                variant="blue"
            />

            @if($isAdmin)
                <x-shared.stat-card
                    icon="bi bi-heart-pulse-fill"
                    label="Kesehatan"
                    :value="$totalKesehatan"
                    subtext="Riwayat kesehatan"
                    variant="dark"
                />

                <x-shared.stat-card
                    icon="bi bi-person-badge-fill"
                    label="User"
                    :value="$totalUser"
                    subtext="Akun sistem"
                    variant="green"
                />
            @endif
        </div>

        {{-- Tables Row --}}
        <div class="row mt-4">
            {{-- Dokumen Terbaru Card --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm border-0 redesigned-card h-100">
                    <div class="card-header redesigned-card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div class="card-header-icon">
                                <i class="bi bi-folder2-open"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Dokumen Terbaru</h5>
                                <small class="text-white-50">Lima arsip dokumen terakhir</small>
                            </div>
                        </div>
                        <a href="{{ route('dokumen.index') }}" class="badge-link">
                            Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table redesigned-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 55px;" class="text-center">No</th>
                                        <th>Informasi Dokumen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($dokumenTerbaru as $dokumen)
                                        <tr>
                                            <td class="text-center">
                                                <span class="num-pill">{{ $loop->iteration }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                                                        <span class="item-title">{{ $dokumen->judul_dokumen }}</span>
                                                    </div>
                                                    <span class="date-badge">
                                                        <i class="bi bi-clock me-1"></i>{{ $dokumen->created_at->format('d-m-Y') }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">
                                                <i class="bi bi-folder-x d-block fs-2 mb-2 text-muted"></i>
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

            {{-- Kegiatan Terbaru Card --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm border-0 redesigned-card h-100">
                    <div class="card-header redesigned-card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <div class="card-header-icon">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Kegiatan Terbaru</h5>
                                <small class="text-white-50">Lima kegiatan terakhir</small>
                            </div>
                        </div>
                        <a href="{{ route('kegiatan.index') }}" class="badge-link">
                            Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table redesigned-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 55px;" class="text-center">No</th>
                                        <th>Informasi Kegiatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kegiatanTerbaru as $kegiatan)
                                        <tr>
                                            <td class="text-center">
                                                <span class="num-pill">{{ $loop->iteration }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="bi bi-calendar-check text-primary fs-5"></i>
                                                        <span class="item-title">{{ $kegiatan->nama_kegiatan ?? $kegiatan->nama }}</span>
                                                    </div>
                                                    <span class="date-badge">
                                                        <i class="bi bi-clock me-1"></i>{{ optional($kegiatan->created_at)->format('d-m-Y') }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">
                                                <i class="bi bi-calendar-x d-block fs-2 mb-2 text-muted"></i>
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
</div>
@endsection