@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        {{-- Header --}}
        <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h4 class="mb-1">

                    Dokumentasi Kegiatan

                </h4>

                <small>

                    {{ $kegiatan->nama_kegiatan }}

                </small>

            </div>

            <div class="d-flex gap-2">

                <a
                    href="{{ route('kegiatan.detail', $kegiatan->id) }}"
                    class="btn btn-secondary btn-app">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

                <a
                    href="{{ route('kegiatan.dokumentasi.create', $kegiatan->id) }}"
                    class="btn btn-success btn-app">

                    <i class="bi bi-upload"></i>

                    Upload Foto

                </a>

            </div>

        </div>

        <div class="card-body">

            {{-- Alert --}}
            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            {{-- Search --}}
            <div class="row mb-4">

                <div class="col-md-6">

                    <input
                        type="text"
                        id="searchDokumentasi"
                        class="form-control"
                        placeholder="Cari dokumentasi...">

                </div>

            </div>

            {{-- Gallery --}}
            <div class="row" id="galleryContainer">

                @forelse($dokumentasi as $foto)

                    <div class="col-lg-4 col-md-6 mb-4 dokumentasi-item">

                        <div class="position-relative">

                            {{-- Tombol Hapus --}}
                            <form
                                action="{{ route('kegiatan.dokumentasi.destroy', $foto->id) }}"
                                method="POST"
                                class="position-absolute top-0 end-0 m-2"
                                style="z-index:20;"
                                onsubmit="return confirm('Yakin ingin menghapus dokumentasi ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-light btn-sm rounded-circle shadow-sm"
                                    title="Hapus Dokumentasi">

                                    <i class="bi bi-trash text-danger"></i>

                                </button>

                            </form>

                            <a
                                href="{{ route('kegiatan.dokumentasi.edit', $foto->id) }}"
                                class="text-decoration-none text-dark">

                                <div class="card shadow-sm border-0 h-100">

                                    <img
                                        src="{{ route('kegiatan.dokumentasi.lihat', $foto->id) }}"
                                        class="card-img-top"
                                        style="height:230px;object-fit:cover;">

                                    <div class="card-body">

                                        <h5 class="mb-2">

                                            {{ $foto->judul_dokumentasi }}

                                        </h5>

                                        <small class="text-muted d-block mb-2">

                                            {{ $foto->created_at->format('d M Y') }}

                                        </small>

                                        <p class="text-muted mb-0">

                                            {{ Str::limit($foto->deskripsi,80) }}

                                        </p>

                                    </div>

                                </div>

                            </a>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="alert alert-info text-center">

                            <i class="bi bi-images me-2"></i>

                            Belum ada dokumentasi kegiatan.

                        </div>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection