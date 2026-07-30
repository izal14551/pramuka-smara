@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Judul Dokumen', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Kategori', 'style' => 'width: 160px;', 'class' => 'text-start'],
        ['label' => 'Retensi Sampai', 'style' => 'width: 140px;', 'class' => 'text-center'],
        ['label' => 'Sisa Hari', 'style' => 'width: 110px;', 'class' => 'text-center'],
        ['label' => 'Status', 'style' => 'width: 140px;', 'class' => 'text-center'],
    ];
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Arsip Akan Kedaluwarsa"
            subtitle="Daftar dokumen yang akan mencapai batas masa retensi dalam 30 hari"
            icon="bi bi-exclamation-triangle-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('dokumen.index') }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <x-shared.table
                :headers="$headers"
                min-width="750px"
                :fixed="true"
            >
                @forelse($dokumen as $item)
                    @php
                        $sisa = now()->diffInDays($item->retensi_sampai, false);
                    @endphp
                    <tr>
                        <td class="text-center text-muted fw-bold" style="padding: 12px 14px;">
                            {{ $loop->iteration }}
                        </td>
                        <td class="fw-semibold text-dark text-start" style="padding: 12px 14px;">
                            {{ $item->judul_dokumen }}
                        </td>
                        <td class="text-start text-nowrap" style="padding: 12px 14px;">
                            {{ $item->kategori }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ \Carbon\Carbon::parse($item->retensi_sampai)->format('d-m-Y') }}
                        </td>
                        <td class="text-center text-nowrap fw-bold text-danger" style="padding: 12px 14px;">
                            {{ $sisa }} Hari
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            @if($sisa <= 7)
                                <span class="badge bg-danger px-2 py-1">Sangat Dekat</span>
                            @else
                                <span class="badge bg-warning text-dark px-2 py-1">Akan Kedaluwarsa</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-check-circle d-block fs-2 mb-2 text-success"></i>
                            Tidak ada dokumen yang akan kedaluwarsa dalam 30 hari.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>
        </div>

    </div>
</div>

@endsection