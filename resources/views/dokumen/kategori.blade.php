@extends('layouts.app')

@section('content')

@php
use App\Services\DocumentStorageService;
@endphp

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header app-header d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <h4 class="mb-0">

                    <i class="bi bi-folder-fill text-warning me-2"></i>

                    {{ $kategori }}

                </h4>

                <nav class="mt-2">

    <small class="text-light">

        Arsip Dokumen

        /

        {{ $kategori }}

    </small>

</nav>

            </div>

            <div class="d-flex gap-2">

                <a href="{{ route('dokumen.index') }}"
                    class="btn btn-secondary btn-header">

                        <i class="bi bi-arrow-left"></i>

                        Kembali

                </a>

                @if(auth()->user()->isAdmin())

                    <a
                        href="{{ route('dokumen.create',['kategori'=>$kategori]) }}"
                        class="btn btn-success btn-header">

                        <i class="bi bi-upload"></i>

                        Upload Dokumen

                    </a>

                @endif

            </div>

        </div>

    <div class="card-body">
    <form method="GET"
      action="{{ route('dokumen.kategori', urlencode($kategori)) }}"
      class="mb-4">

    <div class="input-group">

        <span class="input-group-text bg-white">

            <i class="bi bi-search text-success"></i>

        </span>

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari judul dokumen..."
            value="{{ request('search') }}">

        <a
            href="{{ route('dokumen.kategori', urlencode($kategori)) }}"
            class="btn btn-secondary btn-square">

            <i class="bi bi-arrow-clockwise"></i>

        </a>

    </div>
</form>
<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle text-nowrap">
        <thead class="table-success text-center">

            <tr>

                <th style="width:40px">
                    No
                </th>

                <th style="width:180px">
                    Judul Dokumen
                </th>

                <th style="width:140px">
                    Upload
                </th>

                <th style="width:140px">
                    Retensi Sampai
                </th>

                <th style="width:170px">
                    Status Retensi
                </th>

                <th style="width:260px">
                    Aksi
                </th>

            </tr>


        </thead>

    <tbody>
        @forelse($dokumen as $row)

<tr>

    <td>

        {{ $loop->iteration + ($dokumen->firstItem() - 1) }}

    </td>

    <td>

        {{ $row->judul_dokumen }}

    </td>

    <td>

        {{ $row->created_at->format('d-m-Y') }}

    </td>
    <td class="text-center">

        {{ $row->retensi_format }}

    </td>

    <td class="text-center">

        <span class="badge bg-{{ $row->badge_retensi }}">

            {{ $row->status_retensi }}

        </span>

    </td>

    <td>

    <div class="action-buttons-grid">

        <a href="{{ route('dokumen.view', $row->id) }}"
            target="_blank"
            class="btn btn-primary btn-action">

            <i class="bi bi-eye-fill"></i>
            Lihat

        </a>

        <a href="{{ route('dokumen.download',$row->id) }}"
            class="btn btn-success btn-action">

            <i class="bi bi-download"></i>
            Download

        </a>

    </div>

</td>

</tr>

@empty

<tr>

    <td colspan="6" class="text-center py-5">

        <i class="bi bi-folder-x display-5 text-secondary"></i>

        <h5 class="mt-3">

            Folder Masih Kosong

        </h5>

        <p class="text-muted">

            Belum ada dokumen pada kategori ini.

        </p>

        @if(auth()->user()->isAdmin())

            <a
                href="{{ route('dokumen.create',['kategori'=>$kategori]) }}"
                class="btn btn-success btn-header">

                <i class="bi bi-upload"></i>

                Upload Dokumen

            </a>

        @endif

    </td>

</tr>

@endforelse
</tbody>

</table>

</div>

<div class="mt-4 d-flex justify-content-end">

    {{ $dokumen->links() }}

</div>

</div>

</div>

</div>

@endsection