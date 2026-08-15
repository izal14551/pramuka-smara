@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="card shadow-sm border-0 redesigned-card">

        {{-- Header Page --}}
        <x-shared.page-header
            title="Keranjang Sampah (Trash Bin)"
            subtitle="Daftar data ter-soft-delete yang dapat dipulihkan atau dihapus secara permanen"
            icon="bi bi-trash3-fill"
        >
        </x-shared.page-header>

        <div class="card-body p-3 p-md-4">

            {{-- Summary Alert --}}
            <div class="alert alert-secondary border-0 shadow-sm d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 mb-4">
                <div class="d-flex align-items-center gap-2 text-center text-sm-start">
                    <i class="bi bi-info-circle-fill fs-5 text-primary"></i>
                    <div>
                        <strong class="text-dark">Penyimpanan Soft Delete:</strong>
                        <span class="text-muted small"> Data di halaman ini disembunyikan dari tampilan utama, namun tetap dapat dipulihkan kapan saja.</span>
                    </div>
                </div>
                <span class="badge bg-primary fs-6 px-3 py-2 text-nowrap">Total Terhapus: {{ $totalCount }}</span>
            </div>

            {{-- Category Nav Tabs (Full Width on Desktop, Scrollable on Mobile) --}}
            <div class="trash-nav-wrapper mb-4 overflow-auto pb-1" style="-webkit-overflow-scrolling: touch;">
                <ul class="nav nav-pills flex-nowrap nav-justified bg-light p-2 rounded-3 border gap-1 w-100" id="trashTabs" role="tablist">
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <a class="nav-link fw-semibold text-nowrap w-100 {{ $activeTab === 'anggota' ? 'active bg-primary text-white' : 'text-dark' }}" href="{{ route('trash.index', ['tab' => 'anggota']) }}">
                            <i class="bi bi-people me-1"></i> Anggota ({{ $counts['anggota'] }})
                        </a>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <a class="nav-link fw-semibold text-nowrap w-100 {{ $activeTab === 'dokumen' ? 'active bg-primary text-white' : 'text-dark' }}" href="{{ route('trash.index', ['tab' => 'dokumen']) }}">
                            <i class="bi bi-folder2-open me-1"></i> Dokumen ({{ $counts['dokumen'] }})
                        </a>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <a class="nav-link fw-semibold text-nowrap w-100 {{ $activeTab === 'kegiatan' ? 'active bg-primary text-white' : 'text-dark' }}" href="{{ route('trash.index', ['tab' => 'kegiatan']) }}">
                            <i class="bi bi-calendar-event me-1"></i> Kegiatan ({{ $counts['kegiatan'] }})
                        </a>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <a class="nav-link fw-semibold text-nowrap w-100 {{ $activeTab === 'user' ? 'active bg-primary text-white' : 'text-dark' }}" href="{{ route('trash.index', ['tab' => 'user']) }}">
                            <i class="bi bi-person-gear me-1"></i> Akun User ({{ $counts['user'] }})
                        </a>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <a class="nav-link fw-semibold text-nowrap w-100 {{ $activeTab === 'kesehatan' ? 'active bg-primary text-white' : 'text-dark' }}" href="{{ route('trash.index', ['tab' => 'kesehatan']) }}">
                            <i class="bi bi-heart-pulse me-1"></i> Kesehatan ({{ $counts['kesehatan'] }})
                        </a>
                    </li>
                    <li class="nav-item flex-fill text-center" role="presentation">
                        <a class="nav-link fw-semibold text-nowrap w-100 {{ $activeTab === 'struktur' ? 'active bg-primary text-white' : 'text-dark' }}" href="{{ route('trash.index', ['tab' => 'struktur']) }}">
                            <i class="bi bi-diagram-3 me-1"></i> Struktur ({{ $counts['struktur'] }})
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Tab Contents --}}
            <x-shared.table :headers="[
                ['label' => 'No', 'class' => 'text-center text-nowrap', 'style' => 'width: 50px;'],
                ['label' => 'Detail Data Terhapus', 'class' => 'text-start text-nowrap', 'style' => 'width: 250px; min-width: 200px;'],
                ['label' => 'Keterangan / Kategori', 'class' => 'text-center text-nowrap', 'style' => 'width: 170px;'],
                ['label' => 'Waktu Dihapus', 'class' => 'text-center text-nowrap', 'style' => 'width: 170px;'],
                ['label' => 'Aksi Pemulihan', 'class' => 'text-center text-nowrap', 'style' => 'width: 220px;'],
            ]" minWidth="880px">
                @forelse($trashedData[$activeTab] as $index => $item)
                    <tr>
                        <td class="text-center text-muted fw-bold text-nowrap">{{ $index + 1 }}</td>
                        <td class="fw-semibold text-dark">
                            @if($activeTab === 'anggota')
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-badge text-primary fs-5"></i>
                                    <div>
                                        <div>{{ $item->nama }}</div>
                                        <small class="text-muted fw-normal">NIS: {{ $item->nis }} | Kelas: {{ $item->kelas }}</small>
                                    </div>
                                </div>
                            @elseif($activeTab === 'dokumen')
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                                    <div>
                                        <div class="text-break">{{ $item->judul_dokumen }}</div>
                                        <small class="text-muted fw-normal">Kategori: {{ $item->kategori }}</small>
                                    </div>
                                </div>
                            @elseif($activeTab === 'kegiatan')
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-calendar-check text-success fs-5"></i>
                                    <div>
                                        <div class="text-break">{{ $item->nama_kegiatan }}</div>
                                        <small class="text-muted fw-normal">Lokasi: {{ $item->lokasi }}</small>
                                    </div>
                                </div>
                            @elseif($activeTab === 'user')
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-gear text-info fs-5"></i>
                                    <div>
                                        <div>{{ $item->name }}</div>
                                        <small class="text-muted fw-normal text-break">Email: {{ $item->email }}</small>
                                    </div>
                                </div>
                            @elseif($activeTab === 'kesehatan')
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-heart-pulse text-danger fs-5"></i>
                                    <div>
                                        <div>Anggota: {{ $item->anggota->nama ?? 'Anggota Terhapus' }}</div>
                                        <small class="text-muted fw-normal">Gol. Darah: {{ $item->golongan_darah }}</small>
                                    </div>
                                </div>
                            @elseif($activeTab === 'struktur')
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-diagram-3 text-warning fs-5"></i>
                                    <div>
                                        <div>Jabatan: {{ $item->jabatan }}</div>
                                        <small class="text-muted fw-normal">Pejabat: {{ $item->anggota->nama ?? '-' }}</small>
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            <span class="badge bg-secondary px-3 py-1 text-uppercase text-nowrap">
                                {{ $activeTab }}
                            </span>
                        </td>
                        <td class="text-center text-muted small text-nowrap">
                            {{ $item->deleted_at ? $item->deleted_at->format('d-m-Y H:i') : '-' }}
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="d-flex justify-content-center align-items-center gap-1 text-nowrap">
                                {{-- Restore Button --}}
                                <form action="{{ route('trash.restore', [$activeTab, $item->id]) }}" method="POST" class="d-inline mb-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success fw-semibold px-2 py-1">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                    </button>
                                </form>

                                {{-- Force Delete Button --}}
                                <form action="{{ route('trash.forceDelete', [$activeTab, $item->id]) }}" method="POST" class="d-inline mb-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-force-delete fw-semibold px-2 py-1" title="Hapus Permanen">
                                        <i class="bi bi-x-circle me-1"></i> Permanen
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Tidak ada data terhapus pada kategori <strong>{{ ucfirst($activeTab) }}</strong>.
                        </td>
                    </tr>
                @endforelse
            </x-shared.table>

        </div>
    </div>
</div>

<script>
    document.addEventListener('click', function (e) {
        const button = e.target.closest('.btn-force-delete');
        if (!button) return;

        e.preventDefault();
        const form = button.closest('form');

        Swal.fire({
            title: 'Hapus Permanen?',
            text: 'PERHATIAN: Data ini akan dihapus secara permanen dari database dan TIDAK DAPAN DIKEMBALIKAN LAGI.',
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus Permanen',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>

@endsection
