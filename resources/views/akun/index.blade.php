@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama Pengguna', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Email', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Role / Hak Akses', 'style' => 'width: 140px;', 'class' => 'text-center'],
        ['label' => 'Aksi', 'style' => 'width: 170px;', 'class' => 'text-center'],
    ];
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Header Page --}}
        <x-shared.page-header
            title="Kelola Akun"
            subtitle="Manajemen akun pengguna sistem Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-person-gear"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kelola-akun.create') }}" class="btn btn-success btn-header">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Akun
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Search Bar --}}
            <x-shared.search-bar
                :action="route('kelola-akun.index')"
                placeholder="Cari nama pengguna, email, atau role..."
            />

            {{-- Table Component --}}
            <x-shared.table
                :headers="$headers"
                :pagination="$users"
                min-width="750px"
                :fixed="true"
            >
                @forelse($users as $index => $user)
                    <tr>
                        <td class="text-center text-muted fw-bold text-nowrap" style="padding: 12px 14px;">
                            {{ $users->firstItem() + $index }}
                        </td>
                        <td class="fw-semibold text-dark text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $user->name }}
                        </td>
                        <td class="text-start text-nowrap" style="padding: 12px 14px;">
                            {{ $user->email }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            <span class="badge bg-success px-3 py-1 fw-semibold">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <a href="{{ route('kelola-akun.edit', $user->id) }}" class="btn btn-warning btn-sm text-nowrap px-2 py-1" title="Edit Akun">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                @if(auth()->id() != $user->id)
                                    <form action="{{ route('kelola-akun.destroy', $user->id) }}" method="POST" class="d-inline-block m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-delete text-nowrap px-2 py-1" title="Hapus Akun">
                                            <i class="bi bi-trash-fill me-1"></i>Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-person-x d-block fs-2 mb-2 text-muted"></i>
                            Belum ada data akun pengguna.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

@endsection