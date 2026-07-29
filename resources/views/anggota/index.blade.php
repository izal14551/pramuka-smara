@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h4 class="mb-0">
            Data Anggota
        </h4>

        <small>
            Kelola data anggota Ambalan Pramuka Soegarda - Lanjar
        </small>

    </div>

    <div class="action-buttons">

        @if(auth()->user()->isAdmin())
            <a href="{{ route('anggota.generate.pdf') }}"
            class="btn btn-danger btn-header">

                <i class="bi bi-file-earmark-pdf-fill"></i>

                Generate PDF

            </a>
            <a href="{{ route('anggota.create') }}"
                class="btn btn-success btn-header">

                <i class="bi bi-person-plus-fill"></i>

                Tambah Anggota

            </a>

        @endif

    </div>

</div>

<div class="card-body">

    <form
        method="GET"
        action="{{ route('anggota.index') }}"
        class="mb-4">

        <div class="input-group">

            <span class="input-group-text bg-white">

                <i class="bi bi-search text-success"></i>

            </span>

            <input
                type="text"
                name="search"
                class="form-control"
                value="{{ request('search') }}"
                placeholder="Cari nama anggota, NIS, kelas...">

            <a
                href="{{ route('anggota.index') }}"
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
                    <th style="width:220px">Nama</th>
                    <th style="width:90px">NIS</th>
                    <th style="width:100px">Kelas</th>
                    <th style="width:90px">Angkatan</th>
                    <th style="width:150px">Jenis Kelamin</th>
                    <th style="width:170px">No. HP</th>
                    <th style="width:300px">Alamat</th>
                    <th style="width:90px">Status</th>
                    @if(auth()->user()->isAdmin())
                        <th style="width:210px">Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>

                @forelse ($data as $row)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $row->nama }}</td>

                        <td>{{ $row->nis ?? '-' }}</td>

                        <td>{{ $row->kelas ?? '-' }}</td>

                        <td class="text-center">{{ $row->angkatan ?? '-' }}</td>

                        <td>{{ $row->jenis_kelamin }}</td>

                        <td>{{ $row->no_hp ?? '-' }}</td>

                        <td>{{ $row->alamat ?? '-' }}</td>


                        <td>
                            @if($row->status == 'Aktif')
                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            @elseif($row->status == 'Alumni')
                                <span class="badge bg-primary">
                                    Alumni
                                </span>

                            @elseif($row->status == 'Purna')
                                <span class="badge bg-warning text-dark">
                                    Purna
                                </span>

                            @else
                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        @if(auth()->user()->isAdmin())

                            <td>

                                <div class="action-buttons">

                                    <a href="{{ route('anggota.edit',$row->id) }}"
                                        class="btn btn-warning btn-action">

                                            <i class="bi bi-pencil-square"></i>

                                            Edit

                                    </a>

                                    <form action="{{ route('anggota.destroy',$row->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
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
                        <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}"
                            class="text-center text-muted">
                            Data anggota belum tersedia.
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

<script>

document.querySelector('input[name="search"]')
.addEventListener('keydown', function(e){

    if(e.key === 'Enter'){
        this.form.submit();
    }

});

</script>
@endsection