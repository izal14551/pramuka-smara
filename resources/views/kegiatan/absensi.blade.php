@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        {{-- Header --}}
        <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h4 class="mb-1">

                    Absensi Kegiatan

                </h4>

                <small>

                    {{ $kegiatan->nama_kegiatan }}

                </small>

            </div>

            <a href="{{ route('kegiatan.detail',$kegiatan->id) }}"
                class="btn btn-secondary btn-app">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

            </a>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <form
                action="{{ route('kegiatan.absensi.store',$kegiatan->id) }}"
                method="POST">

                @csrf

                <div class="row mb-4">

                    <div class="col-md-4">

                        <div class="border rounded p-3">

                            <small class="text-muted">

                                Nama Kegiatan

                            </small>

                            <h6 class="mb-0 mt-1">

                                {{ $kegiatan->nama_kegiatan }}

                            </h6>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded p-3">

                            <small class="text-muted">

                                Tanggal

                            </small>

                            <h6 class="mb-0 mt-1">

                                {{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->format('d-m-Y') }}

                            </h6>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded p-3">

                            <small class="text-muted">

                                Total Peserta

                            </small>

                            <h4
                                class="mb-0 mt-1 text-success"
                                id="totalPeserta">

                                {{ $kegiatan->peserta->count() }}

                            </h4>

                        </div>

                    </div>

                </div>
                <div class="row mb-4">

    <div class="col-md-3">

        <div class="card border-success">

            <div class="card-body text-center">

                <small class="text-muted">

                    Hadir

                </small>

                <h3
                    class="text-success mb-0"
                    id="totalHadir">

                    0

                </h3>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-warning">

            <div class="card-body text-center">

                <small class="text-muted">

                    Izin

                </small>

                <h3
                    class="text-warning mb-0"
                    id="totalIzin">

                    0

                </h3>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-info">

            <div class="card-body text-center">

                <small class="text-muted">

                    Sakit

                </small>

                <h3
                    class="text-info mb-0"
                    id="totalSakit">

                    0

                </h3>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card border-danger">

            <div class="card-body text-center">

                <small class="text-muted">

                    Alfa

                </small>

                <h3
                    class="text-danger mb-0"
                    id="totalAlfa">

                    0

                </h3>

            </div>

        </div>

    </div>

</div>

                <div class="table-responsive">

    <table class="table table-bordered table-hover align-middle">

        <thead class="table-success text-center">

            <tr>

                <th width="60">

                    No

                </th>

                <th>

                    Nama Peserta

                </th>

                <th width="140">

                    Kelas

                </th>

                <th width="170">

                    Status Kesehatan

                </th>

                <th class="text-center">

                    Kehadiran

                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($kegiatan->peserta as $peserta)

            @php

                $absensi = \App\Models\Absensi::where('kegiatan_id',$kegiatan->id)
                    ->where('anggota_id',$peserta->anggota_id)
                    ->first();

            @endphp

            <tr>

                <td>

                    {{ $loop->iteration }}

                </td>

                <td>

                    <strong>

                        {{ $peserta->anggota->nama }}

                    </strong>

                </td>

                <td>

                    {{ $peserta->anggota->kelas }}

                </td>

                <td>

                    @if($peserta->status_kelayakan=='Layak')

                        <span class="badge bg-success">

                            Layak

                        </span>

                    @elseif($peserta->status_kelayakan=='Perlu Perhatian')

                        <span class="badge bg-warning text-dark">

                            Perlu Perhatian

                        </span>

                    @else

                        <span class="badge bg-danger">

                            Tidak Disarankan

                        </span>

                    @endif

                </td>

                <td>

                    <div class="d-flex flex-wrap gap-3 justify-content-center">

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="absensi[{{ $peserta->anggota_id }}]"
                                value="Hadir"

                                {{ ($absensi->status ?? 'Hadir')=='Hadir' ? 'checked' : '' }}>

                            <label class="form-check-label">

                                Hadir

                            </label>

                        </div>

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="absensi[{{ $peserta->anggota_id }}]"
                                value="Izin"

                                {{ ($absensi->status ?? '')=='Izin' ? 'checked' : '' }}>

                            <label class="form-check-label">

                                Izin

                            </label>

                        </div>

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="absensi[{{ $peserta->anggota_id }}]"
                                value="Sakit"

                                {{ ($absensi->status ?? '')=='Sakit' ? 'checked' : '' }}>

                            <label class="form-check-label">

                                Sakit

                            </label>

                        </div>

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="absensi[{{ $peserta->anggota_id }}]"
                                value="Alfa"

                                {{ ($absensi->status ?? '')=='Alfa' ? 'checked' : '' }}>

                            <label class="form-check-label">

                                Alfa

                            </label>

                        </div>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5"
                    class="text-center py-4 text-muted">

                    Belum ada peserta kegiatan.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<hr class="my-4">

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <div class="d-flex flex-wrap gap-2">

        <button
            type="button"
            class="btn btn-success btn-app quick-status"
            data-status="Hadir">

            <i class="bi bi-check2-all"></i>

            Semua Hadir

        </button>

        <button
        type="submit"
        class="btn btn-success btn-app">

        <i class="bi bi-floppy-fill"></i>

        Simpan Absensi

    </button>

    </div>

</div>

</form>

</div>

</div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function(){

    const buttons = document.querySelectorAll('.quick-status');

    function updateSummary(){

        let hadir = 0;
        let izin = 0;
        let sakit = 0;
        let alfa = 0;

        document.querySelectorAll('input[type=radio]:checked')
            .forEach(function(radio){

                switch(radio.value){

                    case 'Hadir':
                        hadir++;
                        break;

                    case 'Izin':
                        izin++;
                        break;

                    case 'Sakit':
                        sakit++;
                        break;

                    case 'Alfa':
                        alfa++;
                        break;

                }

            });

        document.getElementById('totalHadir').textContent = hadir;
        document.getElementById('totalIzin').textContent = izin;
        document.getElementById('totalSakit').textContent = sakit;
        document.getElementById('totalAlfa').textContent = alfa;

    }

    buttons.forEach(function(btn){

        btn.addEventListener('click', function(){

            const status = this.dataset.status;

            document.querySelectorAll(
                'input[type=radio][value="'+status+'"]'
            ).forEach(function(radio){

                radio.checked = true;

            });

            updateSummary();

        });

    });

    document.querySelectorAll('input[type=radio]')
        .forEach(function(radio){

            radio.addEventListener('change', updateSummary);

        });

    updateSummary();

});

</script>

@endsection