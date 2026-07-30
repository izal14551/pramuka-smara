@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama File', 'style' => 'width: 250px;', 'class' => 'text-start'],
        ['label' => 'Tahun', 'style' => 'width: 120px;', 'class' => 'text-center'],
        ['label' => 'Download', 'style' => 'width: 140px;', 'class' => 'text-center'],
    ];
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card mb-4">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Arsip Dokumen"
            subtitle="Kumpulan arsip dokumen dan laporan berkala Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-folder2-open"
        />

        <div class="card-body p-3 p-md-4">
            @forelse($arsip as $kategori => $items)
                <div class="mb-4">
                    <h5 class="fw-bold text-success mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-folder-fill text-warning"></i> {{ $kategori }}
                        <span class="badge bg-success fs-6 px-2 py-1 ms-2">{{ count($items) }} File</span>
                    </h5>

                    <x-shared.table
                        :headers="$headers"
                        min-width="600px"
                        :fixed="true"
                    >
                        @foreach($items as $item)
                            <tr>
                                <td class="text-center text-muted fw-bold" style="padding: 12px 14px;">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="fw-semibold text-dark text-start" style="padding: 12px 14px;">
                                    {{ $item->nama_file }}
                                </td>
                                <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                    <span class="badge bg-light text-dark border fw-bold px-2 py-1">
                                        {{ $item->tahun }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap" style="padding: 12px 14px;">
                                    <a href="{{ asset('arsip/'.$item->file) }}" class="btn btn-success btn-sm text-nowrap px-3 py-1" download>
                                        <i class="bi bi-download me-1"></i> Download
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </x-shared.table>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-archive d-block fs-1 mb-2 text-muted"></i>
                    Belum ada arsip dokumen yang tersimpan.
                </div>
            @endforelse
        </div>

    </div>
</div>

@endsection