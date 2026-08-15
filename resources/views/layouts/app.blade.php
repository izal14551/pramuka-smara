<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Sistem Informasi Manajemen Ambalan Pramuka</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Fonts & Bootstrap 5 & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style-final.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('click', function (e) {
            const button = e.target.closest('.btn-delete');
            if (!button) return;

            e.preventDefault();
            const form = button.closest('form');

            Swal.fire({
                title: 'Hapus Data?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>

    @if(session('restore_report'))
        @php
            $report = session('restore_report');
            $itemList = [];
            
            if (!empty($report['recovered']['anggota'])) {
                foreach ($report['recovered']['anggota'] as $name) {
                    $itemList[] = ['name' => $name, 'category' => 'Anggota', 'badge' => 'bg-primary', 'icon' => 'bi-people-fill'];
                }
            }
            if (!empty($report['recovered']['dokumen'])) {
                foreach ($report['recovered']['dokumen'] as $name) {
                    $itemList[] = ['name' => $name, 'category' => 'Dokumen Arsip', 'badge' => 'bg-success', 'icon' => 'bi-folder-fill'];
                }
            }
            if (!empty($report['recovered']['kegiatan'])) {
                foreach ($report['recovered']['kegiatan'] as $name) {
                    $itemList[] = ['name' => $name, 'category' => 'Kegiatan', 'badge' => 'bg-info text-dark', 'icon' => 'bi-calendar-event-fill'];
                }
            }
            if (!empty($report['recovered']['user'])) {
                foreach ($report['recovered']['user'] as $name) {
                    $itemList[] = ['name' => $name, 'category' => 'Akun User', 'badge' => 'bg-secondary', 'icon' => 'bi-person-gear'];
                }
            }
            if (!empty($report['recovered']['kesehatan'])) {
                foreach ($report['recovered']['kesehatan'] as $name) {
                    $itemList[] = ['name' => $name, 'category' => 'Kesehatan', 'badge' => 'bg-danger', 'icon' => 'bi-heart-pulse-fill'];
                }
            }
            if (!empty($report['recovered']['struktur'])) {
                foreach ($report['recovered']['struktur'] as $name) {
                    $itemList[] = ['name' => $name, 'category' => 'Struktur', 'badge' => 'bg-warning text-dark', 'icon' => 'bi-diagram-3-fill'];
                }
            }
        @endphp
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Pemulihan Data (Restore) Berhasil!',
                    width: '650px',
                    confirmButtonText: '<i class="bi bi-check-circle-fill me-1"></i> Selesai & Tutup',
                    confirmButtonColor: '#1b4332',
                    html: `
                        <div class="p-1">
                            @if(count($itemList) > 0)
                                <p class="mb-3 text-muted text-start small">Tabel berikut menampilkan data terhapus yang <strong>berhasil dipulihkan (recovered)</strong> ke dalam sistem:</p>
                                
                                <div class="table-responsive rounded-3 shadow-sm border mb-3" style="max-height: 320px; overflow-y: auto; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                                    <table class="table table-striped table-hover table-bordered align-middle mb-0 text-start" style="font-size: 0.85rem; width: 100%;">
                                        <thead class="table-success text-center sticky-top">
                                            <tr>
                                                <th style="width: 45px; padding: 8px 10px;">No</th>
                                                <th style="padding: 8px 10px;">Nama / Detail Data Dipulihkan</th>
                                                <th style="width: 140px; padding: 8px 10px;">Kategori Data</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($itemList as $index => $item)
                                            <tr>
                                                <td class="text-center fw-bold text-muted" style="padding: 8px 10px;">{{ $index + 1 }}</td>
                                                <td class="fw-semibold text-dark text-break" style="padding: 8px 10px;">{{ $item['name'] }}</td>
                                                <td class="text-center" style="padding: 8px 10px;">
                                                    <span class="badge {{ $item['badge'] }} small"><i class="bi {{ $item['icon'] }} me-1"></i>{{ $item['category'] }}</span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-success border-0 text-start p-3 mb-3">
                                    <i class="bi bi-check-circle-fill me-2 fs-5 text-success"></i>
                                    <strong>Status Database Utuh:</strong> Seluruh data di dalam database sudah dalam kondisi aktif dan utuh (tidak ada data terhapus yang baru dipulihkan).
                                </div>
                            @endif

                            <div class="alert alert-info border-0 p-2 small mb-0 text-start">
                                <i class="bi bi-shield-check me-1"></i> <strong>Auto-Snapshot Cadangan:</strong> File <code>{{ $report['snapshot'] ?? '-' }}</code> telah otomatis dibuat di server sebelum restore.
                            </div>
                        </div>
                    `
                });
            });
        </script>
    @endif

    @if(session('restore_single'))
        @php $single = session('restore_single'); @endphp
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Pemulihan Data Berhasil!',
                    html: `
                        <div class="p-2">
                            <p class="mb-2 text-muted">Data berikut telah berhasil dikembalikan dari Tong Sampah ke sistem:</p>
                            <div class="p-3 bg-light border rounded text-success fw-bold fs-6">
                                {{ $single['detail'] }}
                            </div>
                        </div>
                    `,
                    confirmButtonText: 'Selesai',
                    confirmButtonColor: '#1b4332'
                });
            });
        </script>
    @endif

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true,
                    animation: true,
                    background: '#ffffff',
                    color: '#1b4332',
                    customClass: { popup: 'animated fadeInDown' }
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: '{{ session('error') }}',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
            });
        </script>
    @endif

    @if(session('warning'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: '{{ session('warning') }}',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
            });
        </script>
    @endif
</head>
<body>

    <!-- MOBILE NAVBAR HEADER (HANYA MUNCUL DI LAYAR MOBILE/TABLET) -->
    <header class="mobile-navbar d-lg-none">
        <button type="button" class="mobile-toggle-btn" id="mobileSidebarToggle" aria-label="Toggle Sidebar Navigation">
            <i class="bi bi-list"></i>
        </button>

        <div class="mobile-brand d-flex align-items-center gap-2">
            <span class="fs-5">⚜️</span>
            <div>
                <strong class="d-block text-white" style="font-size: 14px; line-height: 1.2;">Ambalan</strong>
                <small class="text-white-50" style="font-size: 11px;">Soegarda - Lanjar</small>
            </div>
        </div>

        <div class="mobile-user">
            <span class="badge bg-success border border-light">
                <i class="bi bi-person-fill"></i>
            </span>
        </div>
    </header>

    <!-- BACKDROP OVERLAY FOR MOBILE SIDEBAR -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-wrapper">

        {{-- SIDEBAR --}}
        <aside class="sidebar" id="appSidebar">
            <div class="brand d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="brand-icon">⚜️</div>
                    <div>
                        <h4>Ambalan</h4>
                        <p>Soegarda - Lanjar</p>
                    </div>
                </div>

                <!-- Tombol Close Sidebar Khusus Mobile -->
                <button type="button" class="btn-close btn-close-white d-lg-none" id="mobileSidebarClose" aria-label="Close"></button>
            </div>

            <nav class="menu">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Anggota
                </a>

                <a href="{{ route('struktur-organisasi.index') }}" class="{{ request()->routeIs('struktur-organisasi.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3"></i> Struktur Organisasi
                </a>

                <a href="{{ route('dokumen.index') }}" class="{{ request()->routeIs('dokumen.*') ? 'active' : '' }}">
                    <i class="bi bi-folder2-open"></i> Arsip Dokumen
                </a>

                <a href="{{ route('kegiatan.index') }}" class="{{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i> Kegiatan
                </a>

                <a href="{{ route('kesehatan.index') }}" class="{{ request()->routeIs('kesehatan.*') ? 'active' : '' }}">
                    <i class="bi bi-heart-pulse"></i> Riwayat Kesehatan
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('kelola-akun.index') }}" class="{{ request()->routeIs('kelola-akun.*') ? 'active' : '' }}">
                            <i class="bi bi-person-gear"></i> Kelola Akun
                        </a>

                        <a href="{{ route('periode.index') }}" class="{{ request()->routeIs('periode.*') ? 'active' : '' }}">
                            <i class="bi bi-calendar2-check"></i> Manajemen Kepengurusan
                        </a>

                        <a href="{{ route('backup.index') }}" class="{{ request()->routeIs('backup.*') ? 'active' : '' }}">
                            <i class="bi bi-database-fill-gear"></i> Backup & Recovery
                        </a>

                        <a href="{{ route('trash.index') }}" class="{{ request()->routeIs('trash.*') ? 'active' : '' }}">
                            <i class="bi bi-trash3-fill"></i> Keranjang Sampah
                        </a>
                    @endif
                @endauth
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="logout-form mt-auto pt-3">
                @csrf
                <button type="submit" class="logout-btn w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="main-content">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPT HAMBURGER TOGGLE SIDEBAR MOBILE -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('mobileSidebarToggle');
            const closeBtn = document.getElementById('mobileSidebarClose');
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                if (sidebar) sidebar.classList.add('show');
                if (backdrop) backdrop.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('show');
                if (backdrop) backdrop.classList.remove('show');
                document.body.style.overflow = '';
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
        });

        window.onpageshow = function (event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        };
    </script>
    @stack('scripts')
</body>
</html>