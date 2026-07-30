@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama Peserta', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Kelas', 'style' => 'width: 120px;', 'class' => 'text-center'],
        ['label' => 'Status Kesehatan', 'style' => 'width: 180px;', 'class' => 'text-center'],
        ['label' => 'Kehadiran', 'style' => 'width: 280px;', 'class' => 'text-center'],
    ];
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Absensi Kegiatan"
            subtitle="{{ $kegiatan->nama_kegiatan }}"
            icon="bi bi-clipboard-check-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kegiatan.absensi.store', $kegiatan->id) }}" method="POST">
                @csrf

                {{-- Summary Header Row --}}
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <div class="p-3 bg-light rounded border h-100">
                            <small class="text-muted d-block fw-medium">Nama Kegiatan</small>
                            <span class="fw-bold text-dark fs-6 d-block mt-1">{{ $kegiatan->nama_kegiatan }}</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-3 bg-light rounded border h-100">
                            <small class="text-muted d-block fw-medium">Tanggal</small>
                            <span class="fw-bold text-dark fs-6 d-block mt-1">
                                {{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d-m-Y') }}
                            </span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <x-shared.stat-card
                            title="Total Peserta"
                            :value="$kegiatan->peserta->count()"
                            icon="bi-people-fill"
                            color-class="text-success"
                            border-class="border-success"
                        />
                    </div>
                </div>

                {{-- Live Attendance Counter Stat Cards --}}
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm border-top-0 border-end-0 border-bottom-0 border-start border-4 border-success h-100">
                            <div class="card-body p-3 text-center">
                                <small class="text-muted fw-semibold text-uppercase d-block mb-1">Hadir</small>
                                <h3 class="fw-bold text-success mb-0" id="totalHadir">0</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm border-top-0 border-end-0 border-bottom-0 border-start border-4 border-warning h-100">
                            <div class="card-body p-3 text-center">
                                <small class="text-muted fw-semibold text-uppercase d-block mb-1">Izin</small>
                                <h3 class="fw-bold text-warning mb-0" id="totalIzin">0</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm border-top-0 border-end-0 border-bottom-0 border-start border-4 border-info h-100">
                            <div class="card-body p-3 text-center">
                                <small class="text-muted fw-semibold text-uppercase d-block mb-1">Sakit</small>
                                <h3 class="fw-bold text-info mb-0" id="totalSakit">0</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="card shadow-sm border-top-0 border-end-0 border-bottom-0 border-start border-4 border-danger h-100">
                            <div class="card-body p-3 text-center">
                                <small class="text-muted fw-semibold text-uppercase d-block mb-1">Alfa</small>
                                <h3 class="fw-bold text-danger mb-0" id="totalAlfa">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Table Component --}}
                <x-shared.table
                    :headers="$headers"
                    min-width="750px"
                    :fixed="true"
                >
                    @forelse($kegiatan->peserta as $peserta)
                        @php
                            $absensi = \App\Models\Absensi::where('kegiatan_id', $kegiatan->id)
                                ->where('anggota_id', $peserta->anggota_id)
                                ->first();
                        @endphp
                        <tr>
                            <td class="text-center text-muted fw-bold" style="padding: 12px 14px;">
                                {{ $loop->iteration }}
                            </td>
                            <td class="fw-semibold text-dark text-start" style="padding: 12px 14px;">
                                {{ $peserta->anggota->nama ?? '-' }}
                            </td>
                            <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                {{ $peserta->anggota->kelas ?? '-' }}
                            </td>
                            <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                @if($peserta->status_kelayakan == 'Layak')
                                    <span class="badge bg-success px-2 py-2 text-center" style="min-width: 145px;">Layak</span>
                                @elseif($peserta->status_kelayakan == 'Perlu Perhatian')
                                    <span class="badge bg-warning text-dark px-2 py-2 text-center" style="min-width: 145px;">Perlu Perhatian</span>
                                @else
                                    <span class="badge bg-danger px-2 py-2 text-center" style="min-width: 145px;">Tidak Disarankan</span>
                                @endif
                            </td>
                            <td class="text-center" style="padding: 12px 14px;">
                                <div class="d-flex flex-wrap gap-3 justify-content-center align-items-center">
                                    <div class="form-check form-check-inline m-0">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="absensi[{{ $peserta->anggota_id }}]"
                                            id="hadir_{{ $peserta->anggota_id }}"
                                            value="Hadir"
                                            {{ ($absensi->status ?? 'Hadir') == 'Hadir' ? 'checked' : '' }}
                                            style="cursor: pointer;"
                                        >
                                        <label class="form-check-label text-success fw-semibold" for="hadir_{{ $peserta->anggota_id }}" style="cursor: pointer;">
                                            Hadir
                                        </label>
                                    </div>

                                    <div class="form-check form-check-inline m-0">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="absensi[{{ $peserta->anggota_id }}]"
                                            id="izin_{{ $peserta->anggota_id }}"
                                            value="Izin"
                                            {{ ($absensi->status ?? '') == 'Izin' ? 'checked' : '' }}
                                            style="cursor: pointer;"
                                        >
                                        <label class="form-check-label text-warning fw-semibold" for="izin_{{ $peserta->anggota_id }}" style="cursor: pointer;">
                                            Izin
                                        </label>
                                    </div>

                                    <div class="form-check form-check-inline m-0">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="absensi[{{ $peserta->anggota_id }}]"
                                            id="sakit_{{ $peserta->anggota_id }}"
                                            value="Sakit"
                                            {{ ($absensi->status ?? '') == 'Sakit' ? 'checked' : '' }}
                                            style="cursor: pointer;"
                                        >
                                        <label class="form-check-label text-info fw-semibold" for="sakit_{{ $peserta->anggota_id }}" style="cursor: pointer;">
                                            Sakit
                                        </label>
                                    </div>

                                    <div class="form-check form-check-inline m-0">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="absensi[{{ $peserta->anggota_id }}]"
                                            id="alfa_{{ $peserta->anggota_id }}"
                                            value="Alfa"
                                            {{ ($absensi->status ?? '') == 'Alfa' ? 'checked' : '' }}
                                            style="cursor: pointer;"
                                        >
                                        <label class="form-check-label text-danger fw-semibold" for="alfa_{{ $peserta->anggota_id }}" style="cursor: pointer;">
                                            Alfa
                                        </label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada peserta terdaftar pada kegiatan ini.
                            </td>
                        </tr>
                    @endforelse
                </x-shared.table>

                <hr class="my-4">

                {{-- Action Bar --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <button type="button" class="btn btn-outline-success quick-status" data-status="Hadir">
                        <i class="bi bi-check2-all me-1"></i> Tandai Semua Hadir
                    </button>

                    <div class="d-flex gap-2">
                        <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-secondary px-4 py-2">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-success px-4 py-2">
                            <i class="bi bi-floppy-fill me-1"></i> Simpan Absensi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const buttons = document.querySelectorAll('.quick-status');

    function updateSummary(){
        let hadir = 0, izin = 0, sakit = 0, alfa = 0;

        document.querySelectorAll('input[type=radio]:checked').forEach(function(radio){
            switch(radio.value){
                case 'Hadir': hadir++; break;
                case 'Izin': izin++; break;
                case 'Sakit': sakit++; break;
                case 'Alfa': alfa++; break;
            }
        });

        document.getElementById('totalHadir').textContent = hadir;
        document.getElementById('totalIzin').textContent = izin;
        document.getElementById('totalSakit').textContent = sakit;
        document.getElementById('totalAlfa').textContent = alfa;
    }

    buttons.forEach(function(btn){
        btn.addEventListener('click', function(){
            const status = this.dataset.status;
            document.querySelectorAll('input[type=radio][value="'+status+'"]').forEach(function(radio){
                radio.checked = true;
            });
            updateSummary();
        });
    });

    document.querySelectorAll('input[type=radio]').forEach(function(radio){
        radio.addEventListener('change', updateSummary);
    });

    updateSummary();
});
</script>

@endsection