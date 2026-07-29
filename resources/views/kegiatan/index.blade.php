@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h4 class="mb-0">

            Data Kegiatan

        </h4>

        <small>

            Kelola kegiatan Ambalan Pramuka

        </small>

    </div>

    @if(auth()->user()->isAdmin())

    <div class="d-flex gap-2">

        <a href="{{ route('kegiatan.generate.pdf') }}"
            class="btn btn-danger btn-header">

            <i class="bi bi-file-earmark-pdf-fill"></i>

            Generate PDF

        </a>

        <a href="{{ route('kegiatan.create') }}"
            class="btn btn-success btn-header">

            <i class="bi bi-plus-circle-fill"></i>

            Tambah Kegiatan

        </a>

    </div>

    @endif

</div>

<div class="card-body">
    <form method="GET"
      action="{{ route('kegiatan.index') }}"
      class="mb-4">

        <div class="input-group">

            <span class="input-group-text bg-white">

                <i class="bi bi-search text-success"></i>

            </span>

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama kegiatan atau lokasi..."
                value="{{ request('search') }}">

            <a
                href="{{ route('kegiatan.index') }}"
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
                    <th style="width:180px">Nama Kegiatan</th>
                    <th style="width:90px">Tanggal</th>
                    <th style="width:180px">Lokasi</th>
                    <th style="width:110px">Status</th>
                    <th style="width:90px">Peserta</th>
                    <th style="width:120px">Detail</th>
                    @if(auth()->user()->isAdmin())
                       <th style="width:190px">Aksi</th>
                    @endif

                </tr>

            </thead>
            <tbody>

                @forelse($data as $row)

                <tr>
                    <td>
                        {{ $data->firstItem() + $loop->index }}
                    </td>
                    <td>
                        <strong>
                            {{ $row->nama_kegiatan }}
                        </strong>
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse(
                            $row->tanggal_kegiatan
                        )->format('d-m-Y') }}
                    </td>
                    <td>
                        {{ $row->lokasi }}
                    </td>
                    <td>
                        @if($row->status == 'Akan Datang')

                            <span class="badge bg-warning text-dark">

                                Akan Datang

                            </span>

                        @elseif($row->status == 'Berlangsung')

                            <span class="badge bg-primary">

                                Berlangsung

                            </span>

                        @else

                            <span class="badge bg-success">

                                Selesai

                            </span>

                        @endif
                    </td>
                    <td>
                        {{ $row->peserta->count() }}
                        Peserta
                    </td>
                    <td>
                        <a href="{{ route('kegiatan.detail',$row->id) }}"
                            class="btn btn-info btn-action">

                                <i class="bi bi-eye-fill"></i>

                                Detail

                        </a>
                    </td>
                    
                    <td>

                        @if(auth()->user()->isAdmin())

                            <div class="action-buttons">

                                <a href="{{ route('kegiatan.edit',$row->id) }}"
                                    class="btn btn-warning btn-action">

                                        <i class="bi bi-pencil-square"></i>

                                        Edit

                                </a>

                                <form
                                    action="{{ route('kegiatan.destroy', $row->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-action btn-delete">

                                        <i class="bi bi-trash-fill"></i>

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        @else

                            <span class="text-muted">

                                -

                            </span>

                        @endif

                    </td>

                </tr>
                @empty
                <tr>
                    <td
                        colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}"
                        class="text-center py-4">
                        Belum ada data kegiatan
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