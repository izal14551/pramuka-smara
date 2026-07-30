@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Tambah Akun"
            subtitle="Tambahkan akun pengguna sistem Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-person-plus-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kelola-akun.index') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('kelola-akun.store') }}" method="POST" autocomplete="off">
                @csrf

                <div class="row g-3">
                    {{-- Nama Pengguna --}}
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="name"
                            label="Nama Pengguna / Jabatan"
                            placeholder="Contoh: Pradana Putra"
                            :value="old('name')"
                            :required="true"
                        />
                    </div>

                    {{-- Email --}}
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            type="email"
                            name="email"
                            label="Alamat Email"
                            placeholder="contoh@email.com"
                            :value="old('email')"
                            :required="true"
                        />
                    </div>

                    {{-- Role --}}
                    <div class="col-12 col-md-6">
                        <label for="role" class="form-label fw-semibold text-secondary">
                            Role / Hak Akses <span class="text-danger">*</span>
                        </label>
                        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach(['Pradana', 'Kerani', 'Pengurus', 'Pembina', 'Pelatih'] as $r)
                                <option value="{{ $r }}" {{ old('role') == $r ? 'selected' : '' }}>
                                    {{ $r }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Dummy col spacing for desktop alignment --}}
                    <div class="col-12 col-md-6 d-none d-md-block"></div>

                    {{-- Password --}}
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label fw-semibold text-secondary">
                            Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password (min. 6 karakter)"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="col-12 col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold text-secondary">
                            Konfirmasi Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_confirmation', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('kelola-akun.index') }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    if (input.type === "password") {
        input.type = "text";
        if (icon) {
            icon.className = 'bi bi-eye-slash';
        }
    } else {
        input.type = "password";
        if (icon) {
            icon.className = 'bi bi-eye';
        }
    }
}
</script>

@endsection