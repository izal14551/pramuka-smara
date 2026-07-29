@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center">

    <div>

        <h4 class="mb-1">

            Kelola Peserta Kegiatan

        </h4>

        <small>

            {{ $kegiatan->nama_kegiatan }}

        </small>

    </div>

    <div class="d-flex gap-2">

        @if(auth()->user()->isAdmin())

            <a
                href="{{ route('kegiatan.edit-peserta',$kegiatan->id) }}"
                class="btn btn-success btn-app">

                <i class="bi bi-people-fill"></i>

                Edit Peserta

            </a>

        @endif

        <a href="{{ route('kegiatan.detail', $kegiatan->id) }}"
            class="btn btn-secondary btn-app">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>
    </div>

</div>

<div class="card-body">

    {{-- WARNING GLOBAL --}}
    @if($kegiatan->peserta->where('status_kelayakan', 'Tidak Disarankan')->count() > 0)
        <div class="alert alert-danger">
            ⚠ <strong>Peringatan!</strong> Terdapat peserta dengan status
            <strong>Tidak Disarankan</strong>
            karena memiliki risiko kesehatan tinggi.
        </div>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-success text-center">

                <tr>

                    <th>No</th>

                    <th>Nama Anggota</th>

                    <th>Kelas</th>

                    <th>Status Kesehatan</th>

                    <th>Kelayakan</th>

                </tr>

            </thead>

            <tbody>

                @forelse($kegiatan->peserta as $peserta)

                <tr>

                    <td>
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $peserta->anggota->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $peserta->anggota->kelas ?? '-' }}
                    </td>

                    <td>
                        {{ $peserta->status_kelayakan ?? 'Layak' }}
                    </td>

                    <td>
                        @if($peserta->status_kelayakan == 'Layak')

                            <span class="badge bg-success">
                                Layak
                            </span>

                        @elseif($peserta->status_kelayakan == 'Perlu Perhatian')

                            <span class="badge bg-warning text-dark">
                                Perlu Perhatian
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Tidak Disarankan
                            </span>

                            <div class="mt-2">

                                <small class="text-danger fw-semibold">

                                    <i class="bi bi-exclamation-circle-fill me-1"></i>

                                    Risiko kesehatan tinggi.

                                </small>

                            </div>

                        @endif
                    </td>

                </tr>

                @empty

                <tr>
                    <td
                        colspan="5"
                        class="text-center py-4 text-muted">
                        Belum ada peserta kegiatan
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

        </div>

    </div>

</div>

@endsection