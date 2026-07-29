<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Struktur Organisasi</title>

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

<table class="header">

<tr>

<td class="logo" width="15%">

{{-- Logo Sekolah --}}

@if(file_exists(public_path('images/logo2.png')))

<img
    src="{{ public_path('images/logo2.png') }}"
    width="65"
>

@endif

</td>

<td class="judul" width="85%">

                    <h2>GERAKAN PRAMUKA</h2>

                    <h3>GUGUS DEPAN PURBALINGGA 15.701–15.702</h3>

                    <h3>BERPANGKALAN SMA NEGERI 1 PADAMARA</h3>

                    <p>Jl. Raya Padamara Telp. (0281) 7639903 Purbalingga 53372</p>

                </td>

<td class="logo" width="15%">

{{-- Logo Pramuka --}}

@if(file_exists(public_path('images/logo1.png')))

<img
    src="{{ public_path('images/logo1.png') }}"
    width="65"
>

@endif

</td>

</tr>

</table>

<div class="garis"></div>

<div class="subjudul">

STRUKTUR ORGANISASI

<br>

PERIODE

{{ $struktur->first()->periode ?? '-' }}

</div>

<table>

<thead>

<tr>

<th width="8%">No</th>

<th width="37%">Nama Anggota</th>

<th width="35%">Jabatan</th>

<th width="20%">Periode</th>

</tr>

</thead>

<tbody>

@forelse($struktur as $item)

<tr>

<td class="center">

{{ $loop->iteration }}

</td>

<td>

{{ $item->anggota->nama }}

</td>

<td>

{{ $item->jabatan }}

</td>

<td class="center">

{{ $item->periode }}

</td>

</tr>

@empty

<tr>

<td colspan="4" class="center">

Belum ada data.

</td>

</tr>

@endforelse

</tbody>

</table>

<div class="ttd">

<div class="ttd-kanan">

Padamara,

{{ now()->translatedFormat('d F Y') }}

<br><br>

Pradana Ambalan

<div class="nama">

...................................

</div>

</div>

</div>

</body>

</html>