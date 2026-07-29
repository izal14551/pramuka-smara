@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-0">

            Tambah Riwayat Kesehatan

        </h4>

        <small>

            Tambahkan data kesehatan anggota Ambalan Pramuka

        </small>

    </div>

</div>

<div class="card-body">

    <form action="{{ route('kesehatan.store') }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <label class="form-label">
                Nama Anggota
            </label>

            <select name="anggota_id"
                    class="form-select"
                    required>

                <option value="">
                    -- Pilih Anggota --
                </option>

                @foreach($anggota as $a)

                    <option value="{{ $a->id }}">

                        {{ $a->nama }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Golongan Darah
            </label>

            <input
                type="text"
                name="golongan_darah"
                class="form-control"
                placeholder="Contoh: O"
                value="{{ old('golongan_darah') }}">

        </div>

        <div class="mb-3">

            <label class="form-label">
                Riwayat Penyakit
            </label>

            <textarea
                name="riwayat_penyakit"
                class="form-control"
                rows="3"
                placeholder="Masukkan riwayat penyakit (jika ada)">{{ old('riwayat_penyakit') }}</textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Alergi
            </label>

            <textarea
                name="alergi"
                class="form-control"
                rows="3"
                placeholder="Masukkan alergi (jika ada)">{{ old('alergi') }}</textarea>
        </div>

        <div class="mb-3">

            <label class="form-label">
                Kondisi Khusus
            </label>

            <textarea
                name="kondisi_khusus"
                class="form-control"
                rows="3"
                placeholder="Masukkan kondisi khusus (jika ada)">{{ old('kondisi_khusus') }}</textarea>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Status Kelayakan
            </label>

            <select
                name="status_mode"
                class="form-select">

                <option value="otomatis" selected>
                    Otomatis (Rekomendasi Sistem)
                </option>

                <option value="Layak">
                    Layak
                </option>

                <option value="Perlu Perhatian">
                    Perlu Perhatian
                </option>

                <option value="Tidak Disarankan">
                    Tidak Disarankan
                </option>

            </select>

            <small class="text-muted">

                Pilih <strong>Otomatis</strong> agar sistem menghitung status berdasarkan jumlah kondisi kesehatan. Pilih status tertentu apabila diperlukan penyesuaian oleh admin.

            </small>

        </div>

        <div class="alert alert-info">

            <strong>Informasi Penilaian Status</strong>

            <ul class="mb-0 mt-2">

                <li>
                    Kosong semua kondisi → <strong>Layak</strong>
                </li>

                <li>
                    Total 1–2 kondisi → <strong>Perlu Perhatian</strong>
                </li>

                <li>
                    Total 3 kondisi atau lebih → <strong>Tidak Disarankan</strong>
                </li>

                <li>
                    Admin dapat memilih status secara manual apabila diperlukan.
                </li>

            </ul>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">

            <button
                type="submit"
                class="btn btn-success btn-header">

                <i class="bi bi-floppy-fill"></i>

                Simpan

            </button>

            <a href="{{ route('kesehatan.index') }}"
                class="btn btn-secondary btn-header">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

            </a>
        </div>
        
        </form>

    </div> {{-- card-body --}}

</div> {{-- card --}}

</div> {{-- container-fluid --}}

@endsection