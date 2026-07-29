@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">
        Arsip Dokumen
    </h3>

    @foreach($arsip as $kategori => $items)

        <div class="card mb-4">

            <div class="card-header bg-primary text-white">

                <h5>{{ $kategori }}</h5>

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Nama File</th>

                            <th>Tahun</th>

                            <th>Download</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($items as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nama_file }}</td>

                            <td>{{ $item->tahun }}</td>

                            <td>

                                <a href="{{ asset('arsip/'.$item->file) }}"
                                   class="btn btn-success btn-sm"
                                   download>

                                    Download

                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    @endforeach

</div>

@endsection