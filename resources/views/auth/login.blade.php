<x-guest-layout title="Login Sistem Ambalan Pramuka">

    <div class="login-wrapper">
        <div class="login-card">

            <!-- Panel Branding Kiri (Reusable Widget) -->
            <x-auth.branding-panel />

            <!-- Form Login Kanan -->
            <div class="login-right">
                <h2>Masuk Ke Sistem</h2>

                <p class="subtitle">
                    Silakan masuk menggunakan email dan password yang telah terdaftar.
                </p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <x-shared.input
                        label="Email"
                        name="email"
                        type="email"
                        placeholder="Masukkan email"
                        required
                        autofocus
                    />

                    <x-shared.input
                        label="Password"
                        name="password"
                        type="password"
                        placeholder="Masukkan password"
                        required
                    />

                    <x-shared.button type="submit" variant="primary">
                        Login
                    </x-shared.button>
                </form>

                <p class="footer-right">
                    © 2026 Sistem Informasi Ambalan Pramuka <br>
                    SMA Negeri 1 Padamara
                </p>
            </div>

        </div>
    </div>

    <x-slot:scripts>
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

            function togglePasswordVisibility(inputId, btn) {
                const input = document.getElementById(inputId);
                const icon = btn.querySelector('i');
                if (input) {
                    if (input.type === 'password') {
                        input.type = 'text';
                        if (icon) {
                            icon.className = 'bi bi-eye-slash';
                        }
                    } else {
                        input.type = 'password';
                        if (icon) {
                            icon.className = 'bi bi-eye';
                        }
                    }
                }
            }
        </script>

        @if ($errors->has('email') || $errors->has('password'))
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
    </x-slot:scripts>

</x-guest-layout>