@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Edit Kegiatan"
            subtitle="Perbarui data kegiatan Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-pencil-square"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="nama_kegiatan"
                            label="Nama Kegiatan"
                            :value="old('nama_kegiatan', $kegiatan->nama_kegiatan)"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            type="date"
                            name="tanggal_kegiatan"
                            label="Tanggal Kegiatan"
                            :value="old('tanggal_kegiatan', $kegiatan->tanggal_kegiatan)"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="lokasi"
                            label="Lokasi Kegiatan"
                            :value="old('lokasi', $kegiatan->lokasi)"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label fw-semibold text-secondary">
                            Status Kegiatan <span class="text-danger">*</span>
                        </label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Akan Datang" {{ old('status', $kegiatan->status) == 'Akan Datang' ? 'selected' : '' }}>Akan Datang</option>
                            <option value="Berlangsung" {{ old('status', $kegiatan->status) == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                            <option value="Selesai" {{ old('status', $kegiatan->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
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
                            :rows="4"
                            :value="old('deskripsi', $kegiatan->deskripsi)"
                        />
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Update Kegiatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection