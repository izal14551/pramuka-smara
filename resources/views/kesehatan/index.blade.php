@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama Anggota', 'style' => 'width: 210px;', 'class' => 'text-start'],
        ['label' => 'Gol. Darah', 'style' => 'width: 90px;', 'class' => 'text-center'],
        ['label' => 'Riwayat Penyakit', 'style' => 'width: 200px;', 'class' => 'text-start'],
        ['label' => 'Alergi', 'style' => 'width: 160px;', 'class' => 'text-start'],
        ['label' => 'Kondisi Khusus', 'style' => 'width: 200px;', 'class' => 'text-start'],
        ['label' => 'Status Kelayakan', 'style' => 'width: 160px;', 'class' => 'text-center'],
    ];

    if (auth()->user()->isAdmin()) {
        $headers[] = ['label' => 'Aksi', 'style' => 'width: 170px;', 'class' => 'text-center'];
    }
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Header Page --}}
        <x-shared.page-header
            title="Riwayat Kesehatan"
            subtitle="Kelola data kesehatan anggota Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-heart-pulse-fill"
        >
            <x-slot:actionSlot>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('kesehatan.generate.pdf') }}" class="btn btn-danger btn-header">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Generate PDF
                    </a>
                    <a href="{{ route('kesehatan.create') }}" class="btn btn-success btn-header">
                        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Data
                    </a>
                @endif
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Search Bar --}}
            <x-shared.search-bar
                :action="route('kesehatan.index')"
                placeholder="Cari nama anggota, golongan darah, riwayat, alergi, atau status..."
            />

            {{-- Table Component --}}
            <x-shared.table
                :headers="$headers"
                :pagination="$data"
                min-width="950px"
                :fixed="true"
            >
                @forelse($data as $row)
                    <tr>
                        <td class="text-center text-muted fw-bold text-nowrap" style="padding: 12px 14px;">
                            {{ $loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}
                        </td>
                        <td class="fw-semibold text-dark text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->anggota->nama ?? '-' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            <span class="badge bg-light text-dark border fw-bold px-2 py-1">
                                {{ $row->golongan_darah ?: '-' }}
                            </span>
                        </td>
                        <td class="text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->riwayat_penyakit ?: '-' }}
                        </td>
                        <td class="text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->alergi ?: '-' }}
                        </td>
                        <td class="text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->kondisi_khusus ?: '-' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            @if($row->status_kelayakan == 'Layak')
                                <span class="badge bg-success px-2 py-2 text-center" style="min-width: 145px;">Layak</span>
                            @elseif($row->status_kelayakan == 'Perlu Perhatian')
                                <span class="badge bg-warning text-dark px-2 py-2 text-center" style="min-width: 145px;">Perlu Perhatian</span>
                            @else
                                <span class="badge bg-danger px-2 py-2 text-center" style="min-width: 145px;">Tidak Disarankan</span>
                            @endif
                        </td>
                        @if(auth()->user()->isAdmin())
                            <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                <div class="d-flex justify-content-center align-items-center gap-1">
                                    <a href="{{ route('kesehatan.edit', $row->id) }}" class="btn btn-warning btn-sm text-nowrap px-2 py-1" title="Edit Data">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('kesehatan.destroy', $row->id) }}" method="POST" class="d-inline-block m-0 p-0">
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
                        <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="text-center text-muted py-4">
                            <i class="bi bi-heart-pulse d-block fs-2 mb-2 text-muted"></i>
                            Belum ada data riwayat kesehatan.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

@endsection