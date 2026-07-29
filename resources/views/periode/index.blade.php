@extends('layouts.app')

@section('content')

<div class="panel">

    <div class="panel-header">

        <div>

            <h3>Manajemen Kepengurusan</h3>

            <p>Menyelesaikan satu periode kepengurusan Ambalan.</p>

        </div>

    </div>

    <div class="alert alert-warning">

        <h5 class="mb-3">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Perhatian
        </h5>

        <p class="mb-2">

            Saat proses ini dijalankan sistem akan secara otomatis:

        </p>

        <ul class="mb-0">

            <li>Generate PDF Data Anggota.</li>

            <li>Generate PDF Struktur Organisasi.</li>

            <li>Generate PDF Riwayat Kesehatan.</li>

            <li>Generate PDF Data Kegiatan.</li>

            <li>Menyimpan seluruh PDF ke Arsip Dokumen.</li>

            <li>Menghapus seluruh data aktif untuk memulai kepengurusan baru.</li>

        </ul>

    </div>

    <div class="card mt-4 border-0 shadow-sm">

        <div class="card-body">

            <h5 class="mb-3">

                Status Sistem

            </h5>

            <table class="table">

                <tr>

                    <th width="220">

                        Total Anggota

                    </th>

                    <td>

                        {{ \App\Models\Anggota::count() }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Total Pengurus

                    </th>

                    <td>

                        {{ \App\Models\StrukturOrganisasi::count() }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Total Riwayat Kesehatan

                    </th>

                    <td>

                        {{ \App\Models\Kesehatan::count() }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Total Kegiatan

                    </th>

                    <td>

                        {{ \App\Models\Kegiatan::count() }}

                    </td>

                </tr>

            </table>

        </div>

    </div>

    <div class="mt-4">

        <form
            id="formPeriode"
            method="POST"
            action="{{ route('periode.selesaikan') }}">

            @csrf

            <button
                type="button"
                class="btn-submit"
                id="btnPeriode">

                <i class="bi bi-archive-fill"></i>

                Selesaikan Kepengurusan

            </button>

        </form>

    </div>

</div>

@endsection


@push('scripts')

<script>

document.getElementById('btnPeriode').addEventListener('click',function(){

    Swal.fire({

        icon:'warning',

        title:'Selesaikan Kepengurusan?',

        html:`
            Seluruh data aktif akan diarsipkan terlebih dahulu,
            kemudian dihapus dari sistem.<br><br>

            <strong>Arsip PDF tetap tersimpan.</strong>
        `,

        showCancelButton:true,

        confirmButtonText:'Ya, Lanjutkan',

        cancelButtonText:'Batal',

        confirmButtonColor:'#198754',

        cancelButtonColor:'#6c757d'

    }).then((result)=>{

        if(result.isConfirmed){

            document.getElementById('formPeriode').submit();

        }

    });

});

</script>

@endpush