@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        <x-shared.page-header
            title="Kelola Akun Saya"
            subtitle="Perbarui informasi profil dan kata sandi akun Anda"
            icon="bi bi-person-circle"
        >
            <x-slot:actionSlot>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <form action="{{ route('akun.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="name"
                            label="Nama Lengkap"
                            :value="old('name', $user->name)"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            type="email"
                            name="email"
                            label="Alamat Email"
                            :value="old('email', $user->email)"
                            :required="true"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            name="role"
                            label="Role / Hak Akses"
                            :value="ucfirst($user->role)"
                            :readonly="true"
                        />
                    </div>

                    <div class="col-12 col-md-6 d-none d-md-block"></div>

                    <div class="col-12">
                        <hr class="my-3">
                        <h6 class="fw-bold text-success mb-1">Ganti Password</h6>
                        <small class="text-muted d-block mb-3">Biarkan kosong jika tidak ingin mengubah password saat ini.</small>
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            type="password"
                            name="password"
                            label="Password Baru"
                            placeholder="Masukkan password baru"
                        />
                    </div>

                    <div class="col-12 col-md-6">
                        <x-shared.input
                            type="password"
                            name="password_confirmation"
                            label="Konfirmasi Password Baru"
                            placeholder="Ulangi password baru"
                        />
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary px-4 py-2">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success px-4 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection