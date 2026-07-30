@extends('layouts.app')

@section('content')

@php
use App\Services\DocumentStorageService;
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Page Header --}}
        <x-shared.page-header
            title="Arsip Dokumen"
            subtitle="Kelola folder dan dokumen Ambalan Pramuka Soegarda - Lanjar"
            icon="bi bi-folder-fill"
        >
            <x-slot:actionSlot>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('dokumen.create') }}" class="btn btn-success btn-header">
                        <i class="bi bi-cloud-upload-fill me-1"></i> Upload Dokumen
                    </a>
                @endif
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">
            <div class="row g-3 g-md-4">
                @forelse($data as $kategori => $dokumens)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 h-100 folder-hover-card">
                            <div class="card-body p-3 p-md-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="folder-icon-box bg-warning bg-opacity-10 text-warning rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                                            <i class="bi bi-folder-fill fs-2"></i>
                                        </div>
                                        <span class="badge bg-success px-3 py-2 fs-6">
                                            {{ $dokumens->count() }} Dokumen
                                        </span>
                                    </div>

                                    <h5 class="fw-bold text-dark mb-2 text-truncate" title="{{ $kategori }}">
                                        {{ $kategori }}
                                    </h5>

                                    <small class="text-muted d-block mb-3" style="font-size: 12px;">
                                        <i class="bi bi-clock-history me-1"></i>Update Terakhir:
                                        @if($dokumens->count())
                                            <strong>{{ $dokumens->sortByDesc('updated_at')->first()->updated_at->translatedFormat('d F Y') }}</strong>
                                        @else
                                            <span>-</span>
                                        @endif
                                    </small>
                                </div>

                                <div class="pt-3 border-top mt-auto">
                                    <a href="{{ route('dokumen.kategori', urlencode($kategori)) }}" class="btn btn-outline-success w-100 fw-semibold">
                                        <i class="bi bi-folder2-open me-1"></i> Buka Folder
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x d-block fs-1 mb-2 text-muted"></i>
                            Belum ada dokumen yang tersimpan.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<style>
.folder-hover-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-radius: 12px;
}
.folder-hover-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
}
</style>

@endsection