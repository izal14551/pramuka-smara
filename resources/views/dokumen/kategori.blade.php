@extends('layouts.app')

@section('content')

@php
use App\Services\DocumentStorageService;

$headers = [
    ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
    ['label' => 'Judul Dokumen', 'style' => 'width: 220px;', 'class' => 'text-start'],
    ['label' => 'Tanggal Upload', 'style' => 'width: 120px;', 'class' => 'text-center'],
    ['label' => 'Retensi Sampai', 'style' => 'width: 130px;', 'class' => 'text-center'],
    ['label' => 'Status Retensi', 'style' => 'width: 140px;', 'class' => 'text-center'],
    ['label' => 'Aksi', 'style' => 'width: 280px;', 'class' => 'text-center'],
];
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="{{ $kategori }}"
            subtitle="Arsip Dokumen / {{ $kategori }}"
            icon="bi bi-folder-fill"
        >
            <x-slot:actionSlot>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('dokumen.create', ['kategori' => $kategori]) }}" class="btn btn-success btn-header">
                        <i class="bi bi-cloud-upload-fill me-1"></i> Upload Dokumen
                    </a>
                @endif
                <a href="{{ route('dokumen.index') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Search Bar --}}
            <x-shared.search-bar
                :action="route('dokumen.kategori', urlencode($kategori))"
                placeholder="Cari judul dokumen..."
            />

            {{-- Table Component --}}
            <x-shared.table
                :headers="$headers"
                :pagination="$dokumen"
                min-width="850px"
                :fixed="true"
            >
                @forelse($dokumen as $row)
                    <tr>
                        <td class="text-center text-muted fw-bold" style="padding: 12px 14px;">
                            {{ $loop->iteration + ($dokumen->currentPage() - 1) * $dokumen->perPage() }}
                        </td>
                        <td class="fw-semibold text-dark text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $row->judul_dokumen }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ $row->created_at->format('d-m-Y') }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ $row->retensi_format }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            <span class="badge bg-{{ $row->badge_retensi }} px-2 py-1">
                                {{ $row->status_retensi }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <a href="{{ route('dokumen.view', $row->id) }}" target="_blank" class="btn btn-primary btn-sm px-2 py-1 text-nowrap" title="Lihat Dokumen">
                                    <i class="bi bi-eye-fill me-1"></i> Lihat
                                </a>
                                <a href="{{ route('dokumen.download', $row->id) }}" class="btn btn-success btn-sm px-2 py-1 text-nowrap" title="Download Dokumen">
                                    <i class="bi bi-download me-1"></i> Download
                                </a>
                                @if(auth()->user()->isAdmin())
                                        <form action="{{ route('dokumen.destroy', $row->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm px-2 py-1 text-nowrap btn-delete"  title="Hapus Dokumen">
                                                <i class="bi bi-trash-fill me-1"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-folder-x display-5 text-secondary d-block mb-2"></i>
                            <h5 class="fw-bold mb-1">Folder Masih Kosong</h5>
                            <p class="text-muted small mb-3">Belum ada dokumen yang tersimpan pada kategori ini.</p>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('dokumen.create', ['kategori' => $kategori]) }}" class="btn btn-success btn-sm px-3">
                                    <i class="bi bi-cloud-upload-fill me-1"></i> Upload Dokumen Baru
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

@endsection