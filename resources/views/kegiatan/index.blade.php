@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama Kegiatan', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Tanggal', 'style' => 'width: 110px;', 'class' => 'text-center'],
        ['label' => 'Lokasi', 'style' => 'width: 180px;', 'class' => 'text-start'],
        ['label' => 'Status', 'style' => 'width: 120px;', 'class' => 'text-center'],
        ['label' => 'Peserta', 'style' => 'width: 100px;', 'class' => 'text-center'],
        ['label' => 'Detail', 'style' => 'width: 110px;', 'class' => 'text-center'],
    ];

    if (auth()->user()->isAdmin()) {
        $headers[] = ['label' => 'Aksi', 'style' => 'width: 170px;', 'class' => 'text-center'];
    }
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Header Page --}}
        <x-shared.page-header
            title="Data Kegiatan"
            subtitle="Kelola kegiatan Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-calendar-event-fill"
        >
            <x-slot:actionSlot>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('kegiatan.generate.pdf') }}" class="btn btn-danger btn-header">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Generate PDF
                    </a>
                    <a href="{{ route('kegiatan.create') }}" class="btn btn-success btn-header">
                        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kegiatan
                    </a>
                @endif
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Search Bar --}}
            <x-shared.search-bar
                :action="route('kegiatan.index')"
                placeholder="Cari nama kegiatan atau lokasi..."
            />

            {{-- Table Component --}}
            <x-shared.table
                :headers="$headers"
                :pagination="$data"
                min-width="900px"
                :fixed="true"
            >
                @forelse($data as $row)
                    <tr>
                        <td class="text-center text-muted fw-bold text-nowrap" style="padding: 12px 14px;">
                            {{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}
                        </td>
                        <td class="fw-semibold text-dark text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->nama_kegiatan }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ \Carbon\Carbon::parse($row->tanggal_kegiatan)->format('d-m-Y') }}
                        </td>
                        <td class="text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->lokasi ?? '-' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            @if($row->status == 'Akan Datang')
                                <span class="badge bg-warning text-dark px-2 py-1">Akan Datang</span>
                            @elseif($row->status == 'Berlangsung')
                                <span class="badge bg-primary px-2 py-1">Berlangsung</span>
                            @else
                                <span class="badge bg-success px-2 py-1">Selesai</span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            <span class="badge bg-info text-dark px-2 py-1">
                                {{ $row->peserta->count() }} Peserta
                            </span>
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            <a href="{{ route('kegiatan.detail', $row->id) }}" class="btn btn-info btn-sm text-nowrap px-2 py-1 text-white" title="Lihat Detail">
                                <i class="bi bi-eye-fill me-1"></i>Detail
                            </a>
                        </td>
                        @if(auth()->user()->isAdmin())
                            <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                <div class="d-flex justify-content-center align-items-center gap-1">
                                    <a href="{{ route('kegiatan.edit', $row->id) }}" class="btn btn-warning btn-sm text-nowrap px-2 py-1" title="Edit Kegiatan">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('kegiatan.destroy', $row->id) }}" method="POST" class="d-inline-block m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm btn-delete text-nowrap px-2 py-1" title="Hapus Kegiatan">
                                            <i class="bi bi-trash-fill me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="text-center text-muted py-4">
                            <i class="bi bi-calendar-x d-block fs-2 mb-2 text-muted"></i>
                            Belum ada data kegiatan.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

@endsection