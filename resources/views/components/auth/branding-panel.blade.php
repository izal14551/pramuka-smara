@props([
    'logoPramuka' => 'images/logo2.png',
    'logoSekolah' => 'images/logo1.png',
    'title' => 'Sistem Informasi Manajemen Ambalan Pramuka Soegarda-Lanjar',
    'unit' => 'SMA Negeri 1 Padamara',
    'subUnit' => 'Gugus Depan',
    'footer' => 'Ambalan Soegarda-Lanjar'
])

<div class="login-left">
    <div class="logo-group">
        <div class="logo-item">
            <img src="{{ asset($logoPramuka) }}" alt="Logo Pramuka">
        </div>
        <div class="logo-item">
            <img src="{{ asset($logoSekolah) }}" alt="Logo Sekolah">
        </div>
    </div>

    <h4>{{ $title }}</h4>

    <div class="unit-box">
        <span>{{ $subUnit }}</span>
        <strong>{{ $unit }}</strong>
    </div>

    <p class="footer-left">
        {{ $footer }}
    </p>
</div>
