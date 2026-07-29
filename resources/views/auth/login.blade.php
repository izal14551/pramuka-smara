<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Ambalan Pramuka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">

            <div class="login-left">

                <div class="logo-group">
                    <div class="logo-item">
                        <img src="{{ asset('images/logo2.png') }}" alt="Logo Pramuka">
                    </div>

                    <div class="logo-item">
                        <img src="{{ asset('images/logo1.png') }}" alt="Logo Sekolah">
                    </div>
                </div>

                <h4>Sistem Informasi Manajemen Ambalan Pramuka Soegarda-Lanjar</h4>

                <div class="unit-box">
                    <span>Gugus Depan</span>
                    <strong>SMA Negeri 1 Padamara</strong>
                </div>

                <p class="footer-left">
                    Ambalan Soegarda-Lanjar
                </p>
            </div>

            <div class="login-right">
                <h2>Masuk Ke Sistem</h2>

                <p class="subtitle">
                    Silakan masuk menggunakan email dan password yang telah terdaftar.
                </p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            required
                            autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required>

                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                👁️
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        Login
                    </button>
                </form>

                <p class="footer-right">
                    © 2026 Sistem Informasi Ambalan Pramuka <br>
                    SMA Negeri 1 Padamara
                </p>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    const AppAlert = Swal.mixin({
        customClass: {
            popup: 'app-swal',
            title: 'app-swal-title',
            confirmButton: 'app-swal-confirm',
            cancelButton: 'app-swal-cancel'
        },

        buttonsStyling: false,

        showClass: {
            popup: 'animate__animated animate__fadeInDown'
        },

        hideClass: {
            popup: 'animate__animated animate__fadeOutUp'
        }

    });
    </script>
    @if ($errors->has('email'))
    <script>
            AppAlert.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: 'Email atau password yang Anda masukkan salah.',
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#198754',
            width: '330px'
        });
    </script>
    @endif
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = '🙈';
            } else {
                password.type = 'password';
                button.textContent = '👁️';
            }
        }
    </script>

</body>
</html>