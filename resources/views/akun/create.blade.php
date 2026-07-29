@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-0">

            Tambah Akun

        </h4>

        <small>

            Tambahkan akun pengguna sistem

        </small>

    </div>

</div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kelola-akun.store') }}"
                    method="POST"
                    autocomplete="off">
                @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Pengguna</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $kelola_akun->name ?? '') }}"
                            placeholder="Contoh: Pradana Putra"
                            required>
                    </div>
                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="contoh@email.com"
                        value="{{ old('email') }}"
                        autocomplete="off"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Role
                    </label>

                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>

                        <option value="Pradana" {{ old('role') == 'Pradana' ? 'selected' : '' }}>
                            Pradana
                        </option>

                        <option value="Kerani" {{ old('role') == 'Kerani' ? 'selected' : '' }}>
                            Kerani
                        </option>

                        <option value="Pengurus" {{ old('role') == 'Pengurus' ? 'selected' : '' }}>
                            Pengurus
                        </option>

                        <option value="Pembina" {{ old('role') == 'Pembina' ? 'selected' : '' }}>
                            Pembina
                        </option>

                        <option value="Pelatih" {{ old('role') == 'Pelatih' ? 'selected' : '' }}>
                            Pelatih
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Password
                    </label>

                    <div class="input-group">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="new-password"
                            required>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('password', this)">
                            👁
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Konfirmasi Password
                    </label>

                    <div class="input-group">
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('password_confirmation', this)">
                            👁
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button
                        type="submit"
                        class="btn btn-success btn-header">

                        <i class="bi bi-floppy-fill"></i>

                        Simpan

                    </button>

                    <a href="{{ route('kelola-akun.index') }}"
                        class="btn btn-secondary btn-header">

                            <i class="bi bi-arrow-left"></i>

                            Kembali

                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

<script>
function togglePassword(inputId, button)
{
    let input = document.getElementById(inputId);

    if (input.type === "password") {
        input.type = "text";
        button.innerHTML = "🙈";
    } else {
        input.type = "password";
        button.innerHTML = "👁";
    }
}
</script>

@endsection