@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

    <div class="card-header app-header">

    <div>

        <h4 class="mb-1">

            Tambah Kegiatan

        </h4>

        <small>

            Tambahkan kegiatan dan pilih peserta

        </small>

    </div>

</div>

<div class="card-body">
    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('kegiatan.store') }}"
          method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6">

                <label>Nama Kegiatan</label>

                <input type="text"
                       name="nama_kegiatan"
                       class="form-control"
                       required>

            </div>

            <div class="col-md-6">

                <label>Tanggal</label>

                <input type="date"
                       name="tanggal_kegiatan"
                       class="form-control"
                       required>

            </div>

            <div class="col-md-6">

                <label>Lokasi</label>

                <input type="text"
                       name="lokasi"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>
                    Deskripsi Kegiatan
                </label>

                <textarea name="deskripsi"
                    class="form-control"
                    rows="4"></textarea>

            </div>

            <div class="col-md-6">

                <label>Status Kegiatan</label>

                 <select name="status"
                     class="form-select"
                     required>

                        <option value="Akan Datang">
                            Akan Datang
                        </option>

                        <option value="Berlangsung">
                            Berlangsung
                        </option>

                         <option value="Selesai">
                            Selesai
                        </option>

 </select>

</div>

        </div>

        <hr class="my-4">
        

            <h5 class="mb-3">

                Seleksi Peserta

            </h5>

            <p class="text-muted mb-4">

                Pilih anggota yang akan mengikuti kegiatan.

            </p>

            {{-- INFO STATUS --}}
            <div class="alert alert-info">
                <strong>Keterangan:</strong><br>
                🟢 Layak = Aman mengikuti kegiatan<br>
                🟡 Perlu Perhatian = Perlu pengawasan<br>
                🔴 Tidak Disarankan = Sebaiknya tidak mengikuti kegiatan berat
            </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-success text-center">

                    <tr>

                        <th>No</th>

                        <th>Nama</th>

                        <th>Kelas</th>

                        <th>Riwayat Kesehatan</th>

                        <th style="width:160px">Status</th>

                        <th>Pilih</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($anggota as $a)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $a->nama }}</td>

                        <td>{{ $a->kelas }}</td>

                        <td>

                            @if($a->kesehatan)

                                {{ $a->kesehatan->riwayat_penyakit ?: 'Normal' }}

                            @else

                                Normal

                            @endif

                        </td>

                        <td>

                            @if($a->kesehatan)

                                @if($a->kesehatan->status_kelayakan == 'Layak')

                                    <span class="badge rounded-pill bg-success px-3 py-2">
                                        🟢 Layak
                                    </span>

                                @else

                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                        🟡 Perlu Perhatian
                                    </span>

                                @endif

                            @else

                                <span class="badge rounded-pill bg-secondary px-3 py-2">
                                    Belum Ada Data
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <div class="form-check d-flex justify-content-center">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="anggota_id[]"
                                    value="{{ $a->id }}">

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="d-flex gap-2 mt-4">

    <button
        type="submit"
        class="btn btn-success btn-header">

        <i class="bi bi-floppy-fill"></i>

        Simpan

    </button>

    <a href="{{ route('kegiatan.index') }}"
        class="btn btn-secondary btn-header">

            <i class="bi bi-arrow-left"></i>

            Kembali

    </a>

</div>

        </form>

    </div>

    </div>

</div>

@endsection