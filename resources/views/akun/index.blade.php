@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm border-0">
        <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h4 class="mb-0">

                    Kelola Akun

                </h4>

                <small>

                    Manajemen akun pengguna sistem

                </small>
            </div>

            <a href="{{ route('kelola-akun.create') }}"
                class="btn btn-success btn-header">

                    <i class="bi bi-person-plus-fill"></i>

                    Tambah Akun

            </a>
        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('kelola-akun.index') }}" class="mb-4">
                <div class="input-group">

                    <span class="input-group-text bg-white">

                        <i class="bi bi-search text-success"></i>

                    </span>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari jabatan, email, atau role..."
                        value="{{ request('search') }}">

                    <a
                        href="{{ route('kelola-akun.index') }}"
                        class="btn btn-secondary btn-square">

                        <i class="bi bi-arrow-clockwise"></i>

                    </a>

                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-nowrap">
                    <thead class="table-success text-center">
                        <tr>
                            <th style="width:20px">No</th>
                            <th style="width:70px">Jabatan</th>
                            <th style="width:100px">Email</th>
                            <th style="width:70px">Role</th>
                            <th style="width:100px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                            <tr>
                                <td>
                                    {{ $users->firstItem() + $index }}
                                </td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>

                                    <div class="action-buttons">

                                        <a href="{{ route('kelola-akun.edit',$user->id) }}"
                                            class="btn btn-warning btn-action">

                                                <i class="bi bi-pencil-square"></i>

                                                Edit

                                        </a>

                                        @if(auth()->id() != $user->id)

                                            <form action="{{ route('kelola-akun.destroy', $user->id) }}"
                                                method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-danger btn-action btn-delete">

                                                    <i class="bi bi-trash-fill"></i>

                                                    Hapus

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada data akun.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>
@endsection