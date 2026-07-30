@extends('layouts.app')

@section('content')

@php
    $memberHeaders = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama Anggota', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Kelas', 'style' => 'width: 120px;', 'class' => 'text-center'],
        ['label' => 'Riwayat Kesehatan', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Status Kelayakan', 'style' => 'width: 170px;', 'class' => 'text-center'],
        ['label' => 'Pilih', 'style' => 'width: 70px;', 'class' => 'text-center'],
    ];
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Tambah Kegiatan"
            subtitle="Tambahkan kegiatan baru dan seleksi peserta ambalan"
            icon="bi bi-calendar-plus-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kegiatan.store') }}" method="POST">
                @csrf

                {{-- Section Detail Kegiatan --}}
                <h5 class="fw-bold text-success mb-3">
                    <i class="bi bi-info-circle-fill me-2"></i>Informasi Kegiatan
                </h5>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="nama_kegiatan"
                            label="Nama Kegiatan"
                            placeholder="Contoh: Perkemahan Sabtu Minggu (Persami)"
                            :value="old('nama_kegiatan')"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            type="date"
                            name="tanggal_kegiatan"
                            label="Tanggal Kegiatan"
                            :value="old('tanggal_kegiatan')"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="lokasi"
                            label="Lokasi Kegiatan"
                            placeholder="Contoh: Lapangan Utama SMARA"
                            :value="old('lokasi')"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label fw-semibold text-secondary">
                            Status Kegiatan <span class="text-danger">*</span>
                        </label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Akan Datang" {{ old('status') == 'Akan Datang' ? 'selected' : '' }}>Akan Datang</option>
                            <option value="Berlangsung" {{ old('status') == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                            <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <x-shared.input
                            type="textarea"
                            name="deskripsi"
                            label="Deskripsi Kegiatan"
                            placeholder="Tuliskan gambaran umum dan agenda kegiatan..."
                            :rows="3"
                            :value="old('deskripsi')"
                        />
                    </div>
                </div>

                <hr class="my-4">

                {{-- Section Seleksi Peserta --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold text-success mb-1">
                            <i class="bi bi-people-fill me-2"></i>Seleksi Peserta Kegiatan
                        </h5>
                        <p class="text-muted small mb-0">Pilih anggota ambalan yang akan diikutsertakan dalam kegiatan ini.</p>
                    </div>
                </div>

                {{-- Alert Info Status --}}
                <x-shared.alert-banner type="info" title="Panduan Kelayakan Kesehatan Peserta" icon="bi-heart-pulse-fill" class="mb-3">
                    <ul class="list-unstyled mb-0 mt-2 d-flex flex-column gap-2">
                        <li class="d-flex align-items-center flex-wrap gap-2">
                            <span class="badge bg-success px-2 py-2 text-center" style="min-width: 145px;">Layak</span>
                            <span>Aman mengikuti seluruh rangkaian kegiatan.</span>
                        </li>
                        <li class="d-flex align-items-center flex-wrap gap-2">
                            <span class="badge bg-warning text-dark px-2 py-2 text-center" style="min-width: 145px;">Perlu Perhatian</span>
                            <span>Membutuhkan pengawasan ekstra fisik.</span>
                        </li>
                        <li class="d-flex align-items-center flex-wrap gap-2">
                            <span class="badge bg-danger px-2 py-2 text-center" style="min-width: 145px;">Tidak Disarankan</span>
                            <span>Sebaiknya dibebaskan dari kegiatan fisik berat.</span>
                        </li>
                    </ul>
                </x-shared.alert-banner>

                {{-- Table Peserta --}}
                <x-shared.table
                    :headers="$memberHeaders"
                    min-width="750px"
                    :fixed="true"
                >
                    @forelse($anggota as $a)
                        <tr>
                            <td class="text-center text-muted fw-bold" style="padding: 12px 14px;">
                                {{ $loop->iteration }}
                            </td>
                            <td class="fw-semibold text-dark text-start" style="padding: 12px 14px;">
                                {{ $a->nama }}
                            </td>
                            <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                {{ $a->kelas ?? '-' }}
                            </td>
                            <td class="text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                                {{ $a->kesehatan->riwayat_penyakit ?? 'Normal' }}
                            </td>
                            <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                @if($a->kesehatan)
                                    @if($a->kesehatan->status_kelayakan == 'Layak')
                                        <span class="badge bg-success px-2 py-2 text-center" style="min-width: 145px;">Layak</span>
                                    @elseif($a->kesehatan->status_kelayakan == 'Perlu Perhatian')
                                        <span class="badge bg-warning text-dark px-2 py-2 text-center" style="min-width: 145px;">Perlu Perhatian</span>
                                    @else
                                        <span class="badge bg-danger px-2 py-2 text-center" style="min-width: 145px;">Tidak Disarankan</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary px-2 py-2 text-center" style="min-width: 145px;">Belum Ada Data</span>
                                @endif
                            </td>
                            <td class="text-center" style="padding: 12px 14px;">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="anggota_id[]"
                                    value="{{ $a->id }}"
                                    {{ is_array(old('anggota_id')) && in_array($a->id, old('anggota_id')) ? 'checked' : '' }}
                                    style="width: 20px; height: 20px; cursor: pointer;"
                                >
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data anggota ambalan.
                            </td>
                        </tr>
                    @endforelse
                </x-shared.table>

                {{-- Action Buttons --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Kegiatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection