@extends('layouts.app')

@section('content')

@php
    $headers = [
        ['label' => 'No', 'style' => 'width: 50px;', 'class' => 'text-center'],
        ['label' => 'Nama Anggota', 'style' => 'width: 220px;', 'class' => 'text-start'],
        ['label' => 'Kelas', 'style' => 'width: 120px;', 'class' => 'text-center'],
        ['label' => 'Status Kesehatan', 'style' => 'width: 200px;', 'class' => 'text-start'],
        ['label' => 'Kelayakan', 'style' => 'width: 180px;', 'class' => 'text-center'],
    ];
@endphp

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Header Page --}}
        <x-shared.page-header
            title="Kelola Peserta Kegiatan"
            subtitle="{{ $kegiatan->nama_kegiatan }}"
            icon="bi bi-people-fill"
        >
            <x-slot:actionSlot>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('kegiatan.edit-peserta', $kegiatan->id) }}" class="btn btn-success btn-header">
                        <i class="bi bi-person-check-fill me-1"></i> Edit Peserta
                    </a>
                @endif
                <a href="{{ route('kegiatan.detail', $kegiatan->id) }}" class="btn btn-secondary btn-header">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </x-slot:actionSlot>
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Warning Global Alert Banner --}}
            @if($pesertaList->getCollection()->where('status_kelayakan', 'Tidak Disarankan')->count() > 0)
                <x-shared.alert-banner type="danger" title="Peringatan Kelayakan Peserta" icon="bi-exclamation-triangle-fill" class="mb-4">
                    Terdapat peserta dengan status <strong>Tidak Disarankan</strong> karena memiliki risiko kesehatan tinggi. Harap perhatikan kesehatan fisik peserta tersebut selama kegiatan berlangsung.
                </x-shared.alert-banner>
            @endif

            {{-- Table Component --}}
            <x-shared.table
                :headers="$headers"
                :pagination="$pesertaList"
                min-width="700px"
                :fixed="true"
            >
                @forelse($pesertaList as $peserta)
                    <tr>
                        <td class="text-center text-muted fw-bold" style="padding: 12px 14px;">
                            {{ $pesertaList->firstItem() + $loop->index }}
                        </td>
                        <td class="fw-semibold text-dark text-start" style="padding: 12px 14px;">
                            {{ $peserta->anggota->nama ?? '-' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            {{ $peserta->anggota->kelas ?? '-' }}
                        </td>
                        <td class="text-start" style="padding: 12px 14px; white-space: normal; word-break: break-word;">
                            {{ $peserta->status_kelayakan ?? 'Layak' }}
                        </td>
                        <td class="text-center text-nowrap" style="padding: 12px 14px;">
                            @if($peserta->status_kelayakan == 'Layak')
                                <span class="badge bg-success px-2 py-2 text-center" style="min-width: 145px;">Layak</span>
                            @elseif($peserta->status_kelayakan == 'Perlu Perhatian')
                                <span class="badge bg-warning text-dark px-2 py-2 text-center" style="min-width: 145px;">Perlu Perhatian</span>
                            @else
                                <span class="badge bg-danger px-2 py-2 text-center me-1" style="min-width: 145px;">Tidak Disarankan</span>
                                <div class="mt-1">
                                    <small class="text-danger fw-semibold" style="font-size: 11px;">
                                        <i class="bi bi-exclamation-circle-fill me-1"></i>Risiko kesehatan tinggi
                                    </small>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-people d-block fs-2 mb-2 text-muted"></i>
                            Belum ada peserta terdaftar pada kegiatan ini.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

@endsection