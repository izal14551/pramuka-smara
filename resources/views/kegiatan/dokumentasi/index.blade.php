@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Header Page --}}
        <x-shared.page-header
            title="Dokumentasi Kegiatan"
            subtitle="{{ $kegiatan->nama_kegiatan }}"
            icon="bi bi-camera-fill"
        >
            <x-slot:actionSlot>
                <a href="{{ route('kegiatan.dokumentasi.create', $kegiatan->id) }}" class="btn btn-success btn-header">
                    <i class="bi bi-upload me-1"></i> Upload Foto
                </a>
                <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Filter/Search Row --}}
            <div class="row mb-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-success"></i>
                        </span>
                        <input
                            type="text"
                            id="searchDokumentasi"
                            class="form-control border-start-0 ps-0"
                            placeholder="Cari judul dokumentasi..."
                        >
                    </div>
                </div>
            </div>

            {{-- Photo Gallery Grid --}}
            <div class="row g-3 g-md-4" id="galleryContainer">
                @forelse($dokumentasi as $foto)
                    <div class="col-12 col-sm-6 col-lg-4 dokumentasi-item">
                        <div class="card shadow-sm border-0 h-100 gallery-card overflow-hidden position-relative">

                            {{-- Delete Button Overlay --}}
                            <form
                                action="{{ route('kegiatan.dokumentasi.destroy', $foto->id) }}"
                                method="POST"
                                class="position-absolute top-0 end-0 m-2"
                                style="z-index: 10;"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn btn-light btn-sm btn-delete rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                    style="width: 32px; height: 32px;"
                                    title="Hapus Foto"
                                >
                                    <i class="bi bi-trash-fill text-danger"></i>
                                </button>
                            </form>

                            {{-- Photo Card Content --}}
                            <a href="{{ route('kegiatan.dokumentasi.edit', $foto->id) }}" class="text-decoration-none text-dark d-block h-100">
                                <div class="bg-light text-center" style="height: 220px; overflow: hidden;">
                                    <img
                                        src="{{ route('kegiatan.dokumentasi.lihat', $foto->id) }}"
                                        class="w-100 h-100 object-fit-cover gallery-img"
                                        alt="{{ $foto->judul_dokumentasi }}"
                                    >
                                </div>

                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-1 judul-foto text-truncate">
                                        {{ $foto->judul_dokumentasi }}
                                    </h6>
                                    <small class="text-muted d-block mb-2">
                                        <i class="bi bi-calendar-event me-1"></i>{{ $foto->created_at->format('d M Y') }}
                                    </small>
                                    <p class="text-muted small mb-0 line-clamp-2">
                                        {{ Str::limit($foto->deskripsi, 80) }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-images d-block fs-1 mb-2 text-muted"></i>
                            <p class="mb-0">Belum ada foto dokumentasi untuk kegiatan ini.</p>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</div>

<style>
.gallery-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-radius: 12px;
}
.gallery-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
}
.gallery-img {
    transition: transform 0.3s ease;
}
.gallery-card:hover .gallery-img {
    transform: scale(1.04);
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchDokumentasi');
    const items = document.querySelectorAll('.dokumentasi-item');

    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            items.forEach(function (item) {
                const title = item.querySelector('.judul-foto') ? item.querySelector('.judul-foto').innerText.toLowerCase() : '';
                item.style.display = title.includes(keyword) ? '' : 'none';
            });
        });
    }
});
</script>

@endsection