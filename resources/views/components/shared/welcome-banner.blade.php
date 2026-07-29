@props([
    'userName' => '',
    'userRole' => 'Anggota',
    'title' => 'Sistem Informasi Manajemen Ambalan Pramuka',
    'subtitle' => 'Ambalan Soegarda - Lanjar SMA Negeri 1 Padamara',
])

<div {{ $attributes->merge(['class' => 'card shadow-sm border-0 welcome-card mb-4']) }}>
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div class="welcome-info">
                <h3 class="fw-bold mb-1 welcome-title">
                    Selamat Datang, <span class="text-success-custom">{{ $userName }}</span>
                </h3>
                <p class="text-secondary mb-1 fw-semibold welcome-subtitle">
                    {{ $title }}
                </p>
                <p class="text-muted mb-0 small">
                    {{ $subtitle }}
                </p>
            </div>

            <div class="welcome-date-box d-flex flex-column align-items-start align-items-md-end gap-2">
                <span class="welcome-badge">
                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst($userRole) }}
                </span>
                <span class="date-chip">
                    <i class="bi bi-calendar3 me-1 text-success"></i>{{ now()->translatedFormat('l, d F Y') }}
                </span>
            </div>
        </div>
    </div>
</div>
