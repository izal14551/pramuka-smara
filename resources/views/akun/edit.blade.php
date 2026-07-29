@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-0">
            Edit Akun
        </h4>

        <small>
            Perbarui akun pengguna sistem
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

            <form action="{{ route('kelola-akun.update', $akun->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Pengguna
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $akun->name) }}"
                            required>

                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email', $akun->email) }}"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Role
                    </label>

                    <select name="role" class="form-select" required>

                        <option value="">-- Pilih Role --</option>

                       @foreach([
                            'Pradana',
                            'Kerani',
                            'Pengurus',
                            'Pembina',
                            'Pelatih'
                        ] as $role)

                            <option value="{{ $role }}"
                                {{ old('role', $akun->role) == $role ? 'selected' : '' }}>
                                {{ $role }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Password Baru (Opsional)
                    </label>

                    <div class="input-group">
                        <input type="password"
                               name="password"
                               id="edit_password"
                               class="form-control">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('edit_password', this)">
                            👁
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Konfirmasi Password Baru
                    </label>

                    <div class="input-group">
                        <input type="password"
                               name="password_confirmation"
                               id="edit_password_confirmation"
                               class="form-control">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('edit_password_confirmation', this)">
                            👁
                        </button>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button
                        type="submit"
                        class="btn btn-success btn-header">

                        <i class="bi bi-check-circle-fill"></i>

                        Update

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