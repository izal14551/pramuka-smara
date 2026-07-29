@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header app-header d-flex justify-content-between align-items-center">

            <div>

                <h4 class="mb-1">

                    Upload Dokumentasi

                </h4>

                <small>

                    {{ $kegiatan->nama_kegiatan }}

                </small>

            </div>

            <a
                href="{{ route('kegiatan.dokumentasi.index',$kegiatan->id) }}"
                class="btn btn-secondary btn-app">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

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

            <form
                action="{{ route('kegiatan.dokumentasi.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <input
                    type="hidden"
                    name="kegiatan_id"
                    value="{{ $kegiatan->id }}">
                    <div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">

            Judul Dokumentasi

        </label>

        <input
            type="text"
            name="judul_dokumentasi"
            class="form-control"
            placeholder="Contoh : Persami 2026 Hari Pertama"
            required>

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">

            Upload Foto

        </label>

        <input
            id="uploadFoto"
            type="file"
            name="file[]"
            class="form-control"
            multiple
            accept=".jpg,.jpeg,.png"
            required>

        <small class="text-muted">

            Dapat memilih banyak foto sekaligus.

        </small>

    </div>

    <div class="col-12 mb-4">

        <label class="form-label">

            Deskripsi

        </label>

        <textarea
            name="deskripsi"
            rows="4"
            class="form-control"></textarea>

    </div>

</div>
<hr>

<h5 class="mb-3">

    Preview Foto

</h5>

<div class="alert alert-light border d-flex justify-content-between align-items-center flex-wrap mb-3">

    <div>

        <strong id="jumlahFoto">

            0 Foto Dipilih

        </strong>

    </div>

    <div>

        <strong id="totalUkuran">

            Total Ukuran : 0 MB

        </strong>

    </div>

</div>

<div
    id="previewGallery"
    class="row">

</div>

<div class="d-flex gap-2 mt-4">

    <button
        id="btnUpload"
        type="submit"
        class="btn btn-success btn-app">

        <i class="bi bi-upload"></i>

        Upload Dokumentasi

    </button>

    <a
        href="{{ route('kegiatan.dokumentasi.index',$kegiatan->id) }}"
        class="btn btn-secondary btn-app">

        <i class="bi bi-x-circle"></i>

        Batal

    </a>

</div>

</form>
</div>

</div>

</div>
<style>
.remove-preview:hover{

    background:#bb2d3b;

}

</style>
<script>

document.addEventListener('DOMContentLoaded', () => {

const input = document.getElementById('uploadFoto');

const preview = document.getElementById('previewGallery');

const jumlahFoto = document.getElementById('jumlahFoto');

const totalUkuran = document.getElementById('totalUkuran');

let selectedFiles = [];

function renderPreview(){

preview.innerHTML='';

let totalSize=0;

jumlahFoto.innerHTML =
selectedFiles.length+' Foto Dipilih';
selectedFiles.forEach((file,index)=>{

    totalSize += file.size;

    const reader = new FileReader();

    reader.onload = function(e){

        const img = new Image();

        img.onload = function(){

            preview.innerHTML += `

            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">

                <div class="card shadow-sm border-0 h-100 preview-card">
                    <img
                        src="${e.target.result}"
                        class="card-img-top rounded-top"
                        style="
                        height:180px;
                        width:100%;
                        object-fit:contain;
                        background:#f8f9fa;
                        padding:8px;
                        ">

                    <div class="card-body text-center">

                        <strong
                            class="d-block text-truncate mb-2">

                            ${file.name}

                        </strong>

                        <span class="badge bg-success mb-2">

                            ${img.width} × ${img.height}px

                        </span>

                        <br>

                        <small class="text-muted">

                            ${(file.size/1024/1024).toFixed(2)} MB

                        </small>

                    </div>

                </div>

            </div>

            `;

            aktifkanHapus();

        };

        img.src = e.target.result;

    };

    reader.readAsDataURL(file);

});
totalUkuran.innerHTML =
'Total Ukuran : ' +
(totalSize/1024/1024).toFixed(2) +
' MB';

}

input.addEventListener('change',function(){

    selectedFiles = Array.from(this.files);

    if(selectedFiles.length > 50){

        alert('Maksimal 50 foto dalam satu kali upload.');

        input.value='';

        selectedFiles=[];

        renderPreview();

        return;

    }

    renderPreview();

});
});

</script>
@endsection

