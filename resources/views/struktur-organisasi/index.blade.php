@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama Anggota', 'style' => 'width: 250px;', 'class' => 'text-start'],
        ['label' => 'Jabatan', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Periode', 'style' => 'width: 140px;', 'class' => 'text-center'],
    ];

    if (auth()->user()->isAdmin()) {
        $headers[] = ['label' => 'Aksi', 'style' => 'width: 180px;', 'class' => 'text-center'];
    }
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Shared Page Header --}}
        <x-shared.page-header
            title="Struktur Organisasi"
            subtitle="Kelola data kepengurusan Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-diagram-3-fill"
        >
            <x-slot:actionSlot>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('struktur.generate.pdf') }}" class="btn btn-danger btn-header">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Generate PDF
                    </a>
                    <a href="{{ route('struktur-organisasi.create') }}" class="btn btn-success btn-header">
                        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Struktur
                    </a>
                @endif
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Shared Search Bar --}}
            <x-shared.search-bar
                :action="route('struktur-organisasi.index')"
                placeholder="Cari nama anggota, jabatan, atau periode..."
            />

            {{-- Shared Table Component with Colgroup Locking --}}
            <x-shared.table
                :headers="$headers"
                :pagination="$data"
                min-width="840px"
                :fixed="true"
            >
                @forelse ($data as $row)
                    <tr>
                        <td class="text-center text-muted fw-bold text-nowrap" style="padding: 12px 14px;">
                            {{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}
                        </td>
                        <td class="fw-semibold text-dark text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->anggota->nama ?? '-' }}
                        </td>
                        <td class="text-start text-nowrap fw-medium text-dark" style="padding: 12px 14px;">
                            {{ $row->jabatan }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ $row->periode ?? '-' }}
                        </td>
                        @if(auth()->user()->isAdmin())
                            <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                <div class="d-flex justify-content-center align-items-center gap-1">
                                    <a href="{{ route('struktur-organisasi.edit', $row->id) }}" class="btn btn-warning btn-sm text-nowrap px-2 py-1" title="Edit Data">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('struktur-organisasi.destroy', $row->id) }}" method="POST" class="d-inline-block m-0 p-0">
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
                        <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="text-center text-muted py-4">
                            <i class="bi bi-diagram-3 d-block fs-2 mb-2 text-muted"></i>
                            Belum ada data struktur organisasi.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

@endsection