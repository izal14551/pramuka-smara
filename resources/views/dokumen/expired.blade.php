@extends('layouts.app')

@section('page-title', 'Arsip Akan Kedaluwarsa')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header app-header">

            <h4 class="mb-0">
                ⚠ Arsip Akan Kedaluwarsa
            </h4>

            <small>
                Dokumen yang akan mencapai masa retensi dalam 30 hari.
            </small>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-warning text-center">

                        <tr>

                            <th>No</th>

                            <th>Judul Dokumen</th>

                            <th>Kategori</th>

                            <th>Retensi Sampai</th>

                            <th>Sisa Hari</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($dokumen as $item)

                            @php

                                $sisa = now()->diffInDays($item->retensi_sampai, false);

                            @endphp

                            <tr>

                                <td class="text-center">

                                    {{ $loop->iteration }}

                                </td>

                                <td>

                                    {{ $item->judul_dokumen }}

                                </td>

                                <td>

                                    {{ $item->kategori }}

                                </td>

                                <td class="text-center">

                                    {{ \Carbon\Carbon::parse($item->retensi_sampai)->format('d-m-Y') }}

                                </td>

                                <td class="text-center">

                                    {{ $sisa }} Hari

                                </td>

                                <td class="text-center">

                                    @if($sisa <= 7)

                                        <span class="badge bg-danger">

                                            Sangat Dekat

                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">

                                            Akan Kedaluwarsa

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center">

                                    Tidak ada dokumen yang akan kedaluwarsa.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection