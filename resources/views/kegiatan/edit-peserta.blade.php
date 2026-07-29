@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        {{-- Header --}}
        <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h4 class="mb-1">

                    Edit Peserta Kegiatan

                </h4>

                <small>

                    {{ $kegiatan->nama_kegiatan }}

                </small>

            </div>

             <a href="{{ route('kegiatan.detail', $kegiatan->id) }}"
                class="btn btn-secondary btn-app">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

        </div>

        {{-- Body --}}
        <div class="card-body">

            {{-- Error Validation --}}
            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('kegiatan.update-peserta', $kegiatan->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Informasi --}}
                <div class="row mb-4">

                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <small class="text-muted">

                                Nama Kegiatan

                            </small>

                            <h6 class="mb-0 mt-1">

                                {{ $kegiatan->nama_kegiatan }}

                            </h6>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <small class="text-muted">

                                Total Anggota

                            </small>

                            <h4 class="mb-0 mt-1">

                                {{ $anggota->count() }}

                            </h4>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <small class="text-muted">

                                Peserta Dipilih

                            </small>

                            <h4
                                class="mb-0 mt-1 text-success"
                                id="jumlahDipilih">

                                {{ count($pesertaTerpilih) }}

                            </h4>

                        </div>

                    </div>

                </div>

                {{-- Search dan Action --}}
                <div class="row align-items-end mb-4">

                    <div class="col-md-6">

                        <label class="form-label">

                            Cari Anggota

                        </label>

                        <input
                            type="text"
                            id="searchAnggota"
                            class="form-control"
                            placeholder="Cari nama anggota...">

                    </div>

                    <div class="col-md-6 text-md-end mt-3 mt-md-0">

                        <button
                            type="button"
                            id="pilihSemua"
                            class="btn btn-success btn-app">

                            <i class="bi bi-check2-square"></i>

                            Pilih Semua

                        </button>
                        <button
                            type="button"
                            id="resetPilihan"
                            class="btn btn-reset btn-app">

                            <i class="bi bi-arrow-clockwise"></i>

                            Reset

                        </button>

                    </div>

                </div>

                {{-- Tabel Peserta --}}
<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle">

        <thead class="table-success text-center">

            <tr>

                <th width="60" class="text-center">

                    Pilih

                </th>

                <th>

                    Nama Anggota

                </th>

                <th width="150">

                    Kelas

                </th>

                <th width="220">

                    Status Kesehatan

                </th>

            </tr>

        </thead>

        <tbody id="anggotaTable">

            @forelse($anggota as $item)

            <tr class="anggota-row selectable-row">

                {{-- Checkbox --}}
                <td class="text-center">

                    <input
                        type="checkbox"
                        class="form-check-input anggota-checkbox"
                        name="anggota_id[]"
                        value="{{ $item->id }}"
                        {{ in_array($item->id, $pesertaTerpilih) ? 'checked' : '' }}>

                </td>

                {{-- Nama --}}
                <td class="nama-anggota">

                    <strong>

                        {{ $item->nama }}

                    </strong>

                    @if(!empty($item->nis))

                        <br>

                        <small class="text-muted">

                            NIS :
                            {{ $item->nis }}

                        </small>

                    @endif

                </td>

                {{-- Kelas --}}
                <td>

                    {{ $item->kelas ?? '-' }}

                </td>

                {{-- Status --}}
                <td>

                    @if($item->kesehatan)

                        @if($item->kesehatan->status_kelayakan == 'Layak')

                            <span class="badge bg-success">
                                Layak
                            </span>

                        @elseif($item->kesehatan->status_kelayakan == 'Perlu Perhatian')

                            <span class="badge bg-warning text-dark">
                                Perlu Perhatian
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Tidak Disarankan
                            </span>
                        @endif

                        @if(!empty($item->kesehatan->riwayat_penyakit))

                            <div class="small text-muted mt-1">

                                {{ $item->kesehatan->riwayat_penyakit }}

                            </div>

                        @endif

                    @else

                        <span class="badge bg-secondary">

                            Belum Ada Data

                        </span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="4"
                    class="text-center py-4 text-muted">

                    Belum ada data anggota.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<hr class="my-4">

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <strong>

            Total Peserta Dipilih :

        </strong>

        <span
            class="badge bg-success fs-6"
            id="counterPeserta">

            {{ count($pesertaTerpilih) }}

        </span>

    </div>

    {{-- Tombol --}}
<div class="d-flex gap-2">

    <button
        type="submit"
        class="btn btn-success btn-app">
        <i class="bi bi-check-circle-fill"></i>

        Simpan Perubahan

    </button>

    <a href="{{ route('kegiatan.detail', $kegiatan->id) }}"
        class="btn btn-secondary btn-app">
            <i class="bi bi-x-circle"></i>
            Batal
    </a>

</div>

</form>

</div>

</div>

</div>

{{-- Javascript --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput     = document.getElementById('searchAnggota');
    const tableBody       = document.getElementById('anggotaTable');

    const btnPilihSemua   = document.getElementById('pilihSemua');
    const btnReset        = document.getElementById('resetPilihan');

    const counter         = document.getElementById('counterPeserta');
    const jumlahDipilih   = document.getElementById('jumlahDipilih');

    const checkboxes = Array.from(
        document.querySelectorAll('.anggota-checkbox')
    );

    const kondisiAwal = checkboxes.map(cb => cb.checked);



    function updateCounter(){

        let total = 0;

        checkboxes.forEach(function(cb){

            if(cb.checked){

                total++;

            }

        });

        counter.textContent = total;
        jumlahDipilih.textContent = total;

    }



    function updateRowColor(){

        checkboxes.forEach(function(cb){

            const row = cb.closest('tr');

            if(cb.checked){

                row.classList.add('selected');

            }else{

                row.classList.remove('selected');

            }

        });

    }



    function sortRows(){

        const rows = Array.from(
            tableBody.querySelectorAll('tr')
        );

        rows.sort(function(a,b){

            const aChecked =
                a.querySelector('.anggota-checkbox').checked;

            const bChecked =
                b.querySelector('.anggota-checkbox').checked;

            if(aChecked != bChecked){

                return bChecked - aChecked;

            }

            const namaA =
                a.querySelector('.nama-anggota')
                .innerText
                .trim()
                .toLowerCase();

            const namaB =
                b.querySelector('.nama-anggota')
                .innerText
                .trim()
                .toLowerCase();

            return namaA.localeCompare(namaB);

        });

        rows.forEach(function(row){

            tableBody.appendChild(row);

        });

    }



    function refreshUI(){

        updateCounter();

        updateRowColor();

        sortRows();

    }



    refreshUI();



    checkboxes.forEach(function(cb){

        cb.addEventListener('change', function(){

            refreshUI();

        });

    });



    btnPilihSemua.addEventListener('click', function(){

        checkboxes.forEach(function(cb){

            cb.checked = true;

        });

        refreshUI();

    });



    btnReset.addEventListener('click', function(){

        checkboxes.forEach(function(cb,index){

            cb.checked = kondisiAwal[index];

        });

        refreshUI();

    });



    const rows = document.querySelectorAll('.selectable-row');

    rows.forEach(function(row){

        row.addEventListener('click', function(e){

            if(
                e.target.tagName === 'INPUT' ||
                e.target.tagName === 'LABEL'
            ){

                return;

            }

            const checkbox =
                this.querySelector('.anggota-checkbox');

            checkbox.checked = !checkbox.checked;

            refreshUI();

        });

    });



    searchInput.addEventListener('keyup', function(){

        const keyword =
            this.value.toLowerCase();

        document
            .querySelectorAll('.anggota-row')
            .forEach(function(row){

                const nama =
                    row.querySelector('.nama-anggota')
                    .innerText
                    .toLowerCase();

                row.style.display =
                    nama.includes(keyword)
                    ? ''
                    : 'none';

            });

    });

});

</script>

@endsection