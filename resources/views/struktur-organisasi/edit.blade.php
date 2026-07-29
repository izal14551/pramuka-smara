@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Shared Page Header --}}
        <x-shared.page-header
            title="Edit Struktur Organisasi"
            subtitle="Perbarui data kepengurusan Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-pencil-square"
        />

        <div class="card-body p-3 p-md-4">

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-3" role="alert">
                    <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi Kesalahan Validation</h6>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('struktur-organisasi.update', $struktur->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-dark">
                            <i class="bi bi-person me-1 text-success"></i>Nama Anggota <span class="text-danger">*</span>
                        </label>
                        <select name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggota as $item)
                                <option value="{{ $item->id }}" {{ old('anggota_id', $struktur->anggota_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold text-dark">
                            <i class="bi bi-award me-1 text-success"></i>Jabatan <span class="text-danger">*</span>
                        </label>
                        <select name="jabatan" class="form-select @error('jabatan') is-invalid @enderror" required>
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($jabatan as $item)
                                <option value="{{ $item }}" {{ old('jabatan', $struktur->jabatan) == $item ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                        @error('jabatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <x-shared.input
                            name="periode"
                            label="Periode Kepengurusan"
                            placeholder="Contoh: 2026/2027"
                            :value="old('periode', $struktur->periode)"
                            icon="bi bi-calendar-event"
                            required
                        />
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('struktur-organisasi.index') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle-fill me-1"></i> Update Data
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection