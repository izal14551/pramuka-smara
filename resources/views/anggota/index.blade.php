@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama Lengkap', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'NIS', 'style' => 'width: 160px;', 'class' => 'text-center'],
        ['label' => 'Kelas', 'style' => 'width: 90px;', 'class' => 'text-center'],
        ['label' => 'Angkatan', 'style' => 'width: 100px;', 'class' => 'text-center'],
        ['label' => 'Jenis Kelamin', 'style' => 'width: 140px;', 'class' => 'text-center'],
        ['label' => 'No. HP', 'style' => 'width: 150px;', 'class' => 'text-center'],
        ['label' => 'Alamat', 'style' => 'width: 240px;', 'class' => 'text-start'],
        ['label' => 'Status', 'style' => 'width: 110px;', 'class' => 'text-center'],
    ];

    if (auth()->user()->isAdmin()) {
        $headers[] = ['label' => 'Aksi', 'style' => 'width: 180px;', 'class' => 'text-center'];
    }
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Shared Page Header --}}
        <x-shared.page-header
            title="Data Anggota"
            subtitle="Kelola data anggota Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-people-fill"
        >
            <x-slot:actionSlot>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('anggota.generate.pdf') }}" class="btn btn-danger btn-header">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Generate PDF
                    </a>
                    <a href="{{ route('anggota.create') }}" class="btn btn-success btn-header">
                        <i class="bi bi-person-plus-fill me-1"></i> Tambah Anggota
                    </a>
                @endif
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Shared Search Bar --}}
            <x-shared.search-bar
                :action="route('anggota.index')"
                placeholder="Cari nama anggota, NIS, kelas..."
            />

            {{-- Shared Table Component with Colgroup Locking --}}
            <x-shared.table
                :headers="$headers"
                :pagination="$data"
                min-width="1460px"
                :fixed="true"
            >
                @forelse ($data as $row)
                    <tr>
                        <td class="text-center text-muted fw-bold text-nowrap" style="padding: 12px 14px;">
                            {{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}
                        </td>
                        <td class="fw-semibold text-dark text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->nama }}
                        </td>
                        <td class="text-center font-monospace text-nowrap" style="padding: 12px 14px; font-size: 13px; letter-spacing: -0.2px;">
                            {{ $row->nis ?? '-' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ $row->kelas ?? '-' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ $row->angkatan ?? '-' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            @if($row->jenis_kelamin == 'Laki-laki')
                                <span class="badge bg-info-subtle text-info border border-info-subtle">
                                    <i class="bi bi-gender-male me-1"></i>Laki-laki
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="bi bi-gender-female me-1"></i>Perempuan
                                </span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ $row->no_hp ?? '-' }}
                        </td>
                        <td class="text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->alamat ?? '-' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            @if($row->status == 'Aktif')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>Aktif
                                </span>
                            @elseif($row->status == 'Alumni')
                                <span class="badge bg-primary">
                                    <i class="bi bi-mortarboard me-1"></i>Alumni
                                </span>
                            @elseif($row->status == 'Purna')
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-award me-1"></i>Purna
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle me-1"></i>Nonaktif
                                </span>
                            @endif
                        </td>
                        @if(auth()->user()->isAdmin())
                            <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                <div class="d-flex justify-content-center align-items-center gap-1">
                                    <a href="{{ route('anggota.edit', $row->id) }}" class="btn btn-warning btn-sm text-nowrap px-2 py-1" title="Edit Data">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('anggota.destroy', $row->id) }}" method="POST" class="d-inline-block m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-delete text-nowrap px-2 py-1" title="Hapus Data">
                                            <i class="bi bi-trash-fill me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 10 : 9 }}" class="text-center text-muted py-4">
                            <i class="bi bi-person-x d-block fs-2 mb-2 text-muted"></i>
                            Data anggota tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

@endsection