@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'Pilih', 'style' => 'width: 60px;', 'class' => 'text-center'],
        ['label' => 'Nama Anggota', 'style' => 'width: 250px;', 'class' => 'text-start'],
        ['label' => 'Kelas', 'style' => 'width: 120px;', 'class' => 'text-center'],
        ['label' => 'Status Kesehatan', 'style' => 'width: 220px;', 'class' => 'text-start'],
    ];
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Edit Peserta Kegiatan"
            subtitle="{{ $kegiatan->nama_kegiatan }}"
            icon="bi bi-person-check-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kegiatan.update-peserta', $kegiatan->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Summary Stats Row --}}
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <div class="p-3 bg-light rounded border h-100">
                            <small class="text-muted d-block fw-medium">Nama Kegiatan</small>
                            <span class="fw-bold text-dark fs-6 d-block mt-1">{{ $kegiatan->nama_kegiatan }}</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <x-shared.stat-card
                            title="Total Anggota"
                            :value="$anggota->count()"
                            icon="bi-people-fill"
                            color-class="text-primary"
                            border-class="border-primary"
                        />
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card shadow-sm border-top-0 border-end-0 border-bottom-0 border-start border-4 border-success h-100">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <small class="text-muted text-uppercase fw-semibold d-block">Peserta Dipilih</small>
                                    <h4 class="mb-0 fw-bold text-success" id="jumlahDipilih">{{ count($pesertaTerpilih) }}</h4>
                                </div>
                                <div class="stat-icon bg-success bg-opacity-10 text-success rounded p-2 fs-3">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Search & Action Controls --}}
                <div class="row align-items-end g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label for="searchAnggota" class="form-label fw-semibold text-secondary mb-1">
                            <i class="bi bi-search me-1"></i>Cari Anggota
                        </label>
                        <input
                            type="text"
                            id="searchAnggota"
                            class="form-control"
                            placeholder="Ketik nama anggota untuk memfilter..."
                        >
                    </div>
                    <div class="col-12 col-md-6 text-md-end">
                        <div class="d-flex gap-2 justify-content-md-end">
                            <button type="button" id="pilihSemua" class="btn btn-outline-success">
                                <i class="bi bi-check2-square me-1"></i> Pilih Semua
                            </button>
                            <button type="button" id="resetPilihan" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise me-1"></i> Reset Pilihan
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Table Component --}}
                <x-shared.table
                    :headers="$headers"
                    min-width="700px"
                    :fixed="true"
                >
                    <tbody id="anggotaTable">
                        @forelse($anggota as $item)
                            <tr class="anggota-row selectable-row" style="cursor: pointer;">
                                {{-- Checkbox --}}
                                <td class="text-center" style="padding: 12px 14px;">
                                    <input
                                        type="checkbox"
                                        class="form-check-input anggota-checkbox"
                                        name="anggota_id[]"
                                        value="{{ $item->id }}"
                                        {{ in_array($item->id, $pesertaTerpilih) ? 'checked' : '' }}
                                        style="width: 18px; height: 18px; cursor: pointer;"
                                    >
                                </td>

                                {{-- Nama --}}
                                <td class="nama-anggota text-start" style="padding: 12px 14px;">
                                    <strong class="text-dark d-block">{{ $item->nama }}</strong>
                                    @if(!empty($item->nis))
                                        <small class="text-muted" style="font-size: 11px;">NIS: {{ $item->nis }}</small>
                                    @endif
                                </td>

                                {{-- Kelas --}}
                                <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                    {{ $item->kelas ?? '-' }}
                                </td>

                                {{-- Status Kesehatan --}}
                                <td class="text-start" style="padding: 12px 14px;">
                                    @if($item->kesehatan)
                                        @if($item->kesehatan->status_kelayakan == 'Layak')
                                            <span class="badge bg-success px-2 py-2 text-center" style="min-width: 145px;">Layak</span>
                                        @elseif($item->kesehatan->status_kelayakan == 'Perlu Perhatian')
                                            <span class="badge bg-warning text-dark px-2 py-2 text-center" style="min-width: 145px;">Perlu Perhatian</span>
                                        @else
                                            <span class="badge bg-danger px-2 py-2 text-center" style="min-width: 145px;">Tidak Disarankan</span>
                                        @endif

                                        @if(!empty($item->kesehatan->riwayat_penyakit))
                                            <small class="text-muted d-block mt-1" style="font-size: 11px;">
                                                Riwayat: {{ $item->kesehatan->riwayat_penyakit }}
                                            </small>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary px-2 py-2 text-center" style="min-width: 145px;">Belum Ada Data</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada data anggota ambalan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-shared.table>

                <hr class="my-4">

                {{-- Footer Bar --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-semibold text-secondary">Total Peserta Dipilih:</span>
                        <span class="badge bg-success fs-6 px-3 py-2" id="counterPeserta">
                            {{ count($pesertaTerpilih) }}
                        </span>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-secondary px-4 py-2">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-success px-4 py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<style>
.selectable-row.selected {
    background-color: rgba(25, 135, 84, 0.08) !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchAnggota');
    const tableBody = document.getElementById('anggotaTable');
    const btnPilihSemua = document.getElementById('pilihSemua');
    const btnReset = document.getElementById('resetPilihan');
    const counter = document.getElementById('counterPeserta');
    const jumlahDipilih = document.getElementById('jumlahDipilih');

    const checkboxes = Array.from(document.querySelectorAll('.anggota-checkbox'));
    const kondisiAwal = checkboxes.map(cb => cb.checked);

    function updateCounter() {
        let total = 0;
        checkboxes.forEach(function(cb) {
            if(cb.checked) total++;
        });
        counter.textContent = total;
        jumlahDipilih.textContent = total;
    }

    function updateRowColor() {
        checkboxes.forEach(function(cb) {
            const row = cb.closest('tr');
            if(cb.checked) {
                row.classList.add('selected');
            } else {
                row.classList.remove('selected');
            }
        });
    }

    function refreshUI() {
        updateCounter();
        updateRowColor();
    }

    refreshUI();

    checkboxes.forEach(function(cb) {
        cb.addEventListener('change', function() {
            refreshUI();
        });
    });

    if (btnPilihSemua) {
        btnPilihSemua.addEventListener('click', function() {
            checkboxes.forEach(function(cb) {
                cb.checked = true;
            });
            refreshUI();
        });
    }

    if (btnReset) {
        btnReset.addEventListener('click', function() {
            checkboxes.forEach(function(cb, index) {
                cb.checked = kondisiAwal[index];
            });
            refreshUI();
        });
    }

    const rows = document.querySelectorAll('.selectable-row');
    rows.forEach(function(row) {
        row.addEventListener('click', function(e) {
            if(e.target.tagName === 'INPUT' || e.target.tagName === 'LABEL') return;
            const checkbox = this.querySelector('.anggota-checkbox');
            if(checkbox) {
                checkbox.checked = !checkbox.checked;
                refreshUI();
            }
        });
    });

    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.anggota-row').forEach(function(row) {
                const nama = row.querySelector('.nama-anggota') ? row.querySelector('.nama-anggota').innerText.toLowerCase() : '';
                row.style.display = nama.includes(keyword) ? '' : 'none';
            });
        });
    }
});
</script>

@endsection