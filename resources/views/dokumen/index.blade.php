@extends('layouts.app')

@section('content')

@php
use App\Services\DocumentStorageService;
@endphp

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h4 class="mb-0">

            Arsip Dokumen

        </h4>

        <small>

            Kelola dokumen Ambalan Pramuka

        </small>

    </div>

    @if(auth()->user()->isAdmin())

        <a href="{{ route('dokumen.create') }}"
            class="btn btn-success btn-header">

                <i class="bi bi-upload"></i>

                Upload Dokumen

        </a>

    @endif

</div>

<div class="card-body">

</div>

<div class="card-body">

    <div class="row g-4">

    @forelse($data as $kategori => $dokumens)

        <div class="col-md-6 col-lg-4">

            <div class="card h-100 shadow-sm border-0 folder-card">

                <div class="card-body">

                    <div class="d-flex align-items-center mb-3">

                        <div class="display-5 me-3">

                            📁

                        </div>

                        <div>

                            <h5 class="mb-1">

                                {{ $kategori }}

                            </h5>

                            <div class="mt-2">

                                <span class="badge bg-success">

                                    {{ $dokumens->count() }} Dokumen

                                </span>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <p class="text-muted small mb-4">

                        <strong>

                            Update Terakhir

                        </strong>

                        <br>

                        @if($dokumens->count())

                            {{ $dokumens->sortByDesc('updated_at')->first()->updated_at->translatedFormat('d F Y') }}

                        @else

                            -

                        @endif

                    </p>

                    <hr>

                    <a href="{{ route('dokumen.kategori', urlencode($kategori)) }}"
                       class="btn btn-success">

                        Buka Folder

                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-info text-center">

                Belum ada dokumen yang tersimpan.

            </div>

        </div>

    @endforelse

    </div>

        </div>

</div>

</div>

@endsection