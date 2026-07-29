@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

        <div>

            <h4 class="mb-0">

                Riwayat Kesehatan

            </h4>

            <small>

                Kelola data kesehatan anggota Ambalan Pramuka

            </small>

        </div>

        @if(auth()->user()->isAdmin())

            <div class="action-buttons">

                <a href="{{ route('kesehatan.generate.pdf') }}"
                    class="btn btn-danger btn-header">

                        <i class="bi bi-file-earmark-pdf-fill"></i>

                        Generate PDF

                </a>

                <a href="{{ route('kesehatan.create') }}"
                    class="btn btn-success btn-header">

                        <i class="bi bi-plus-circle-fill"></i>

                        Tambah Data

                </a>
            </div>

        @endif

    </div>

<div class="card-body">
    <form method="GET"
      action="{{ route('kesehatan.index') }}"
      class="mb-4">

        <div class="input-group">

            <span class="input-group-text bg-white">

                <i class="bi bi-search text-success"></i>

            </span>

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama anggota, golongan darah, riwayat, alergi, atau status..."
                value="{{ request('search') }}">

            <a
                href="{{ route('kesehatan.index') }}"
                class="btn btn-secondary btn-square">

                <i class="bi bi-arrow-clockwise"></i>

            </a>

        </div>

    </form>

    <div class="table-responsive custom-table-scroll">

    <table class="table table-bordered table-hover align-middle text-nowrap">

            <thead class="table-success text-center">
                <tr>
                    <th style="width:40px">No</th>
                    <th style="width:210px">Nama</th>
                    <th style="width:90px">Gol. Darah</th>
                    <th style="width:220px">Riwayat Penyakit</th>
                    <th style="width:160px">Alergi</th>
                    <th style="width:240px">Kondisi Khusus</th>
                    <th style="width:170px">Status</th>
                    <th style="width:190px">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($data as $row)
                <tr>

                    <td>
                        {{ $data->firstItem() + $loop->index }}
                    </td>

                    <td>
                        {{ $row->anggota->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $row->golongan_darah ?? '-' }}
                    </td>

                    <td>
                        {{ $row->riwayat_penyakit ?? '-' }}
                    </td>

                    <td>
                        {{ $row->alergi ?? '-' }}
                    </td>

                    <td>
                        {{ $row->kondisi_khusus ?: '-' }}
                    </td>


                   <td class="text-center">
                        @if($row->status_kelayakan == 'Layak')

                            <span class="status-layak">
                                Layak
                            </span>

                        @elseif($row->status_kelayakan == 'Perlu Perhatian')

                            <span class="status-perhatian">
                                Perlu Perhatian
                            </span>

                        @else

                            <span class="status-tidak">
                                Tidak Disarankan
                            </span>

                        @endif
                    </td>

                    <td>

                        @if(auth()->user()->isAdmin())

                            <div class="action-buttons">

                                <a href="{{ route('kesehatan.edit',$row->id) }}"
                                    class="btn btn-warning btn-action">

                                        <i class="bi bi-pencil-square"></i>

                                        Edit

                                </a>

                                <form action="{{ route('kesehatan.destroy', $row->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-header btn-delete">

                                        <i class="bi bi-trash-fill"></i>

                                        Hapus

                                    </button>
                                </form>

                            </div>

                        @else

                            <span class="text-muted">—</span>

                        @endif

                    </td>

                </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center">

                            Belum ada data kesehatan.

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

@endsection