@extends('layouts.app')

@section('content')

<div class="panel">

    <div class="panel-header">

        <div>

            <h3>Kelola Akun</h3>

            <p>Perbarui informasi akun pengguna</p>

        </div>

    </div>

    @if(session('success'))

        <div class="alert-success-custom">

            {{ session('success') }}

        </div>

    @endif

    <form action="{{ route('akun.update') }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">

            <label>Nama</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $user->name) }}"
                   required>

        </div>

        <div class="form-group">

            <label>Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $user->email) }}"
                   required>

        </div>

        <div class="form-group">

            <label>Role</label>

            <input type="text"
                   class="form-control"
                   value="{{ ucfirst($user->role) }}"
                   readonly>

        </div>

        <hr style="margin:25px 0;">

        <h5>Ganti Password</h5>

        <p style="margin-bottom:15px;color:#6b7280;">
            Kosongkan jika tidak ingin mengubah password
        </p>

        <div class="form-group">

            <label>Password Baru</label>

            <input type="password"
                   name="password"
                   class="form-control">

        </div>

        <div class="form-group">

            <label>Konfirmasi Password</label>

            <input type="password"
                   name="password_confirmation"
                   class="form-control">

        </div>

        <div class="form-action">

            <button type="submit"
                    class="btn-submit">

                Simpan Perubahan

            </button>

            <a href="{{ route('dashboard') }}"
               class="btn-kembali">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection