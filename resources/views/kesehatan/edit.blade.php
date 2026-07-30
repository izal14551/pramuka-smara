@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Edit Riwayat Kesehatan"
            subtitle="Perbarui data kesehatan anggota Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-pencil-square"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kesehatan.index') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kesehatan.update', $kesehatan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    {{-- Select Anggota --}}
                    <div class="col-12 col-md-6">
                        <label for="anggota_id" class="form-label fw-semibold text-secondary">
                            Nama Anggota <span class="text-danger">*</span>
                        </label>
                        <select name="anggota_id" id="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                            @foreach($anggota as $item)
                                <option value="{{ $item->id }}" {{ old('anggota_id', $kesehatan->anggota_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }} ({{ $item->kelas ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Golongan Darah --}}
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="golongan_darah"
                            label="Golongan Darah"
                            placeholder="Contoh: O, A, B, AB"
                            :value="old('golongan_darah', $kesehatan->golongan_darah)"
                        />
                    </div>

                    {{-- Status Mode --}}
                    <div class="col-12">
                        <label for="status_mode" class="form-label fw-semibold text-secondary">
                            Status Kelayakan Fisik/Kesehatan
                        </label>
                        <select name="status_mode" id="status_mode" class="form-select @error('status_mode') is-invalid @enderror">
                            <option value="otomatis" {{ old('status_mode', 'otomatis') == 'otomatis' ? 'selected' : '' }}>
                                Otomatis (Rekomendasi Sistem)
                            </option>
                            <option value="Layak" {{ old('status_mode') == 'Layak' ? 'selected' : '' }}>🟢 Layak</option>
                            <option value="Perlu Perhatian" {{ old('status_mode') == 'Perlu Perhatian' ? 'selected' : '' }}>🟡 Perlu Perhatian</option>
                            <option value="Tidak Disarankan" {{ old('status_mode') == 'Tidak Disarankan' ? 'selected' : '' }}>🔴 Tidak Disarankan</option>
                        </select>
                        <small class="text-muted d-block mt-1">
                            Pilih <strong>Otomatis</strong> agar sistem mengkalkulasi ulang status berdasarkan data kesehatan terbaru.
                        </small>
                        @error('status_mode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Textareas --}}
                    <div class="col-12">
                        <x-shared.input
                            type="textarea"
                            name="riwayat_penyakit"
                            label="Riwayat Penyakit"
                            placeholder="Masukkan riwayat penyakit (jika ada)..."
                            :rows="3"
                            :value="old('riwayat_penyakit', $kesehatan->riwayat_penyakit)"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            type="textarea"
                            name="alergi"
                            label="Alergi"
                            placeholder="Masukkan alergi (jika ada)..."
                            :rows="3"
                            :value="old('alergi', $kesehatan->alergi)"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            type="textarea"
                            name="kondisi_khusus"
                            label="Kondisi Khusus"
                            placeholder="Masukkan kondisi khusus (jika ada)..."
                            :rows="3"
                            :value="old('kondisi_khusus', $kesehatan->kondisi_khusus)"
                        />
                    </div>
                </div>

                {{-- Alert Info Assessment --}}
                <x-shared.alert-banner type="info" title="Panduan Penilaian Status Otomatis oleh Sistem" icon="bi-info-circle-fill" class="mt-4">
                    <ul class="mb-0 ps-3 mt-1" style="font-size: 13px;">
                        <li>Tidak ada riwayat penyakit/alergi/kondisi khusus → <strong>Layak (🟢)</strong></li>
                        <li>Terdapat 1–2 kondisi kesehatan → <strong>Perlu Perhatian (🟡)</strong></li>
                        <li>Terdapat 3 atau lebih kondisi kesehatan → <strong>Tidak Disarankan (🔴)</strong></li>
                        <li>Admin dapat menentukan opsi status secara manual apabila diperlukan penyesuaian lapangan.</li>
                    </ul>
                </x-shared.alert-banner>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('kesehatan.index') }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection