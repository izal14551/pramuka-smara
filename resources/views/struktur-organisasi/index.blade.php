@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h4 class="mb-0">

            Struktur Organisasi

        </h4>

        <small>

            Kelola struktur organisasi Ambalan Pramuka

        </small>

    </div>

    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('struktur.generate.pdf') }}"
                class="btn btn-danger btn-header">

                <i class="bi bi-file-earmark-pdf-fill"></i>

                Generate PDF

            </a>
            <a href="{{ route('struktur-organisasi.create') }}"
                class="btn btn-success btn-header">

                    <i class="bi bi-plus-circle-fill"></i>

                    Tambah Struktur

            </a>

        @endif

    </div>

</div>

<div class="card-body">
    <form method="GET"
      action="{{ route('struktur-organisasi.index') }}"
      class="mb-4">

      <div class="input-group">

            <span class="input-group-text bg-white">

                <i class="bi bi-search text-success"></i>

            </span>

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama anggota, jabatan, atau periode..."
                value="{{ request('search') }}">

            <a
                href="{{ route('struktur-organisasi.index') }}"
                class="btn btn-secondary btn-square">

                <i class="bi bi-arrow-clockwise"></i>

            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle text-nowrap">

            <thead class="table-success text-center">

                <tr>

                    <th style="width:40px">No</th>
                    <th style="width:220px">Nama Anggota</th>
                    <th style="width:180px">Jabatan</th>
                    <th style="width:160px">Periode</th>
                    @if(auth()->user()->isAdmin())

                        <th width="190">Aksi</th>

                    @endif

                </tr>

            </thead>

            <tbody>

                @forelse($data as $row)

                <tr>
                    <td class="text-center">
                        {{ $data->firstItem() + $loop->index }}
                    </td>

                    <td>
                        {{ $row->anggota->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $row->jabatan }}
                    </td>

                    <td class="text-center">
                        {{ $row->periode }}
                    </td>
                    @if(auth()->user()->isAdmin())
                        <td>

                            <div class="action-buttons">

                                <a href="{{ route('struktur-organisasi.edit',$row->id) }}"
                                    class="btn btn-warning btn-action">

                                        <i class="bi bi-pencil-square"></i>

                                        Edit

                                </a>

                                <form
                                    action="{{ route('struktur-organisasi.destroy',$row->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-action">
                                        <i class="bi bi-trash-fill"></i>
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>
                    @endif
                </tr>

                @empty

                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="text-center">
                        Belum ada data struktur
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>
    <div class="mt-4 d-flex justify-content-end">

        {{ $data->links() }}

    </div>

    </div>

</div>

</div>

@endsection