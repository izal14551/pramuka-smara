<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>

Laporan Kegiatan

</title>

<style>

            @page{
                margin:30px;
            }

            body{
                font-family: Helvetica, Arial, sans-serif;
                font-size:11px;
                color:#000;
                line-height:1.4;
            }

            /* ===========================
            KOP SURAT
            =========================== */

            .header{
                width:100%;
                border-collapse:collapse;
            }

            .logo{
                width:90px;
                text-align:center;
                vertical-align:middle;
            }

            .logo img{
                width:72px;
                height:auto;
            }

            .judul{
                text-align:center;
                vertical-align:middle;
                line-height:1.15;
            }

            .judul h2{
                margin:0;
                font-size:15px;
                font-weight:bold;
            }

            .judul h3{
                margin:2px 0;
                font-size:12px;
            }

            .judul p{
                margin:3px 0 0;
                font-size:10px;
            }

            /* Garis kop */
            .garis{
                border-top:3px solid #000;
                border-bottom:1px solid #000;
                height:2px;
                margin:10px 0 18px;
            }

            /* ===========================
            JUDUL DOKUMEN
            =========================== */

            .subjudul{
                text-align:center;
                font-size:16px;
                font-weight:bold;
                margin-bottom:20px;
            }

            /* ===========================
            TABEL
            =========================== */

            table{
                width:100%;
                border-collapse:collapse;
            }

            table th{
                border:1px solid #000;
                background:#efefef;
                padding:7px;
                text-align:center;
                font-weight:bold;
            }

            table td{
                border:1px solid #000;
                padding:6px;
                vertical-align:middle;
            }

            .center{
                text-align:center;
            }

            /* ===========================
            TANDA TANGAN
            =========================== */

            .ttd{
                width:100%;
                margin-top:45px;
            }

            .ttd-kanan{
                width:260px;
                float:right;
                text-align:center;
            }

            .nama{
                margin-top:75px;
                text-decoration:underline;
                font-weight:bold;
            }

    </style>
</head>

<body>

<div class="footer">

<script type="text/php">

if(isset($pdf)){

    $font=$fontMetrics->get_font("Helvetica","normal");

    $pdf->page_text(

        500,

        815,

        "Halaman {PAGE_NUM} / {PAGE_COUNT}",

        $font,

        9

    );

}

</script>

</div>

<table
width="100%"
style="border-collapse:collapse;">

<tr>

<td
width="15%"
align="center"
style="border:.6px solid #777;padding:10px;">

@if(file_exists(public_path('images/logo2.png')))

<img
src="{{ public_path('images/logo2.png') }}"
width="65">

@endif

</td>

<td class="judul" width="85%">

                    <h2>GERAKAN PRAMUKA</h2>

                    <h3>GUGUS DEPAN PURBALINGGA 15.701–15.702</h3>

                    <h3>BERPANGKALAN SMA NEGERI 1 PADAMARA</h3>

                    <p>Jl. Raya Padamara Telp. (0281) 7639903 Purbalingga 53372</p>

                </td>

<td
width="15%"
align="center"
style="border:.6px solid #777;padding:10px;">

@if(file_exists(public_path('images/logo1.png')))

<img
src="{{ public_path('images/logo1.png') }}"
width="65">

@endif

</td>

</tr>

</table>

<hr style="border:2px solid #000;margin-top:5px;margin-bottom:2px;">

<hr style="border:0.7px solid #000;margin-top:0;margin-bottom:25px;">

<div class="subjudul">

LAPORAN KEGIATAN

</div>

<div class="subjudul2">

GERAKAN PRAMUKA AMBALAN SOEGARDA – LANJAR

</div>
<div class="section">

A. IDENTITAS KEGIATAN

</div>

<table class="info">

<tr>

    <td width="25%"><strong>Nama Kegiatan</strong></td>

    <td width="2%">:</td>

    <td>{{ $kegiatan->nama_kegiatan }}</td>

</tr>

<tr>

    <td><strong>Tanggal</strong></td>

    <td>:</td>

    <td>

        {{ \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->translatedFormat('d F Y') }}

    </td>

</tr>

<tr>

    <td><strong>Lokasi</strong></td>

    <td>:</td>

    <td>

        {{ $kegiatan->lokasi ?: '-' }}

    </td>

</tr>

<tr>

    <td><strong>Status Kegiatan</strong></td>

    <td>:</td>

    <td>

        {{ $kegiatan->status }}

    </td>

</tr>

<tr>

    <td><strong>Deskripsi</strong></td>

    <td>:</td>

    <td>

        {{ $kegiatan->deskripsi ?: '-' }}

    </td>

</tr>

</table>

<div class="section">

RINGKASAN KEGIATAN

</div>

<table class="info">

<tr>

    <td width="35%"><strong>Total Peserta</strong></td>

    <td width="2%">:</td>

    <td>

        {{ $kegiatan->peserta->count() }} Orang

    </td>

</tr>

<tr>

    <td><strong>Hadir</strong></td>

    <td>:</td>

    <td>

        {{ $kegiatan->absensi->where('status_kehadiran','Hadir')->count() }}

        Orang

    </td>

</tr>

<tr>

    <td><strong>Izin</strong></td>

    <td>:</td>

    <td>

        {{ $kegiatan->absensi->where('status_kehadiran','Izin')->count() }}

        Orang

    </td>

</tr>

<tr>

    <td><strong>Sakit</strong></td>

    <td>:</td>

    <td>

        {{ $kegiatan->absensi->where('status_kehadiran','Sakit')->count() }}

        Orang

    </td>

</tr>

<tr>

    <td><strong>Tidak Hadir</strong></td>

    <td>:</td>

    <td>

        {{ $kegiatan->absensi->where('status_kehadiran','Tidak Hadir')->count() }}

        Orang

    </td>

</tr>

<tr>

    <td><strong>Jumlah Dokumentasi</strong></td>

    <td>:</td>

    <td>

        {{ $kegiatan->dokumentasi->count() }}

        Foto

    </td>

</tr>

</table>
<div class="section">

B. DAFTAR PESERTA

</div>

<table>

    <thead>

        <tr>

            <th width="8%">No</th>

            <th width="42%">Nama Peserta</th>

            <th width="20%">Kelas</th>

            <th width="30%">Status Kelayakan</th>

        </tr>

    </thead>

    <tbody>

        @forelse($kegiatan->peserta as $peserta)

        <tr>

            <td class="center">

                {{ $loop->iteration }}

            </td>

            <td>

                {{ $peserta->anggota->nama ?? '-' }}

            </td>

            <td class="center">

                {{ $peserta->anggota->kelas ?? '-' }}

            </td>

            <td class="center">

                @php

                    $kesehatan = $peserta->anggota->kesehatan;

                @endphp

                @if($kesehatan)

                    {{ $kesehatan->status_kelayakan }}

                @else

                    Belum Ada Data

                @endif

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="4" class="center">

                Belum ada peserta kegiatan.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

<div style="page-break-after:always;"></div>
<div class="section">

C. REKAP ABSENSI PESERTA

</div>

<table>

    <thead>

        <tr>

            <th width="8%">No</th>

            <th width="42%">Nama Peserta</th>

            <th width="20%">Kelas</th>

            <th width="30%">Status Kehadiran</th>

        </tr>

    </thead>

    <tbody>

        @forelse($kegiatan->absensi as $absen)

        <tr>

            <td class="center">

                {{ $loop->iteration }}

            </td>

            <td>

                {{ $absen->anggota->nama ?? '-' }}

            </td>

            <td class="center">

                {{ $absen->anggota->kelas ?? '-' }}

            </td>

            <td class="center">

                @switch($absen->status_kehadiran)

                    @case('Hadir')

                        ✔ Hadir

                        @break

                    @case('Izin')

                        Izin

                        @break

                    @case('Sakit')

                        Sakit

                        @break

                    @case('Tidak Hadir')

                        Tidak Hadir

                        @break

                    @default

                        -

                @endswitch

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="4" class="center">

                Belum ada data absensi.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

<div style="page-break-after:always;"></div>
<div class="section">

D. DOKUMENTASI KEGIATAN

</div>

@forelse($kegiatan->dokumentasi as $foto)
    <table
        style="
        width:78%;
        margin:0 auto 18px auto;
        border-collapse:collapse;
        page-break-inside:avoid;
        ">

    <tr>

    <td
    width="60%"
    style="
        border:0.8px solid #666;
        padding:12px;
        text-align:center;
        vertical-align:middle;
">

@php
    $gambar = storage_path('app/public/' . $foto->file);
@endphp

@if(file_exists($gambar))

    <img
        src="file://{{ $gambar }}"
        style="
            width:auto;
            height:auto;
            max-width:320px;
            max-height:220px;
            display:block;
            margin:auto;
        ">

@else

    <div style="font-size:11px;color:#999;">
        Gambar tidak ditemukan
    </div>

@endif
</td>

<td
    width="40%"
    style="
        border:0.8px solid #666;
        padding:15px;
        vertical-align:top;
">

<div
    style="
        font-size:15px;
        font-weight:bold;
        margin-bottom:12px;
    ">

Gambar {{ $loop->iteration }}

</div>

<div
    style="
        font-size:13px;
        font-weight:bold;
        margin-bottom:10px;
    ">

{{ $foto->judul_dokumentasi }}

</div>

@if($foto->deskripsi)

<div
    style="
        font-size:13px;
        text-align:justify;
        line-height:1.6;
    ">

{{ $foto->deskripsi }}

</div>

@endif

</td>

</tr>

</table>

@empty

<div
style="
border:1px solid #999;
padding:30px;
text-align:center;
">

Belum ada dokumentasi kegiatan.

</div>

@endforelse

<div style="page-break-after:always;"></div>
<div class="section">

E. PENUTUP

</div>

<p style="text-align:justify; line-height:1.8;">

Laporan kegiatan ini disusun sebagai bentuk dokumentasi dan
pertanggungjawaban atas pelaksanaan kegiatan Gerakan Pramuka
Ambalan Soegarda–Lanjar SMA Negeri 1 Padamara.

Dokumen ini diharapkan menjadi arsip administrasi,
bahan evaluasi,
serta referensi dalam pelaksanaan kegiatan kepramukaan
pada periode berikutnya.

</p>

<br><br>

<div style="width:100%; text-align:right;">

Padamara,

{{ now()->translatedFormat('d F Y') }}

</div>

<br><br><br>

<table style="width:100%; border:none;">

<tr style="border:none;">

<td
style="
width:50%;
text-align:center;
border:none;
">

<strong>

Pradana Putra

</strong>

<br><br><br><br><br>

<u>

....................................

</u>

</td>

<td
style="
width:50%;
text-align:center;
border:none;
">

<strong>

Pradana Putri

</strong>

<br><br><br><br><br>

<u>

....................................

</u>

</td>

</tr>

</table>

<br><br>

<div
style="
text-align:center;
font-weight:bold;
">

Mengetahui,

</div>

<br>

<table
style="
width:100%;
border:none;
page-break-inside: avoid !important;
">

<tr style="border:none;">

<td
style="
width:50%;
text-align:center;
border:none;
">

<strong>

Pembina

</strong>

<br><br><br><br><br>

<u>

....................................

</u>

</td>

<td
style="
width:50%;
text-align:center;
border:none;
">

<strong>

Pelatih

</strong>

<br><br><br><br><br>

<u>

....................................

</u>

</td>

</tr>

</table>

</body>

</html>