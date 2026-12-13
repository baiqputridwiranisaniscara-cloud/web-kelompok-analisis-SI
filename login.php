
<?php
$status = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Rental Mobil</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-container">

        <!-- BAGIAN KIRI -->
        <div class="auth-visual">

            <div class="brand">RENTAL<span> MOBIL</span></div>

            <div class="visual-content">
                <div class="eyebrow">Layanan Penyewaan Mobil</div>

                <h1>Perjalanan Nyaman Dimulai dari Sini.</h1>

                <p>
                    Temukan kendaraan yang sesuai dengan kebutuhan
                    perjalanan Anda melalui layanan penyewaan mobil kami.
                </p>

                <div class="car-illustration">
                    <img src="assets/images/mobil/login-car.png"
                         alt="Mobil Penyewaan">
                </div>
            </div>

            <div class="visual-footer">
                Sistem Informasi Penyewaan Mobil
            </div>

        </div>

        <!-- BAGIAN KANAN -->
        <div class="auth-form-area">
            <div class="auth-form">

                <div class="form-heading">
                    <div class="small-title">Selamat Datang Kembali</div>
                    <h2>Login Akun</h2>
                    <p>Silakan masukkan username dan password untuk melanjutkan.</p>
                </div>

                <?php if ($status === 'berhasil'): ?>
                    <div class="form-alert success">
                        Registrasi berhasil. Silakan login menggunakan akun Anda.
                    </div>
                <?php elseif ($status === 'gagal'): ?>
                    <div class="form-alert error">
                        Username atau password salah. Silakan coba kembali.
                    </div>
                <?php elseif ($status === 'kosong'): ?>
                    <div class="form-alert error">
                        Username dan password wajib diisi.
                    </div>
                <?php endif; ?>

                <form action="process/proses_login.php" method="POST">

                    <div class="auth-field">
                        <label for="username">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="password">Password</label>

                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="password-input"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password', this)"
                            >Lihat</button>
                        </div>
                    </div>

                    <button type="submit" class="auth-button">
                        Login Sekarang
                    </button>

                </form>

                <div class="auth-switch">
                    Belum punya akun?
                    <a href="register.php">Daftar sekarang</a>
                </div>

                <div class="form-note">
                    © <?php echo date('Y'); ?> Sistem Informasi Penyewaan Mobil
                </div>

            </div>
        </div>

    </div>
</div>

<script>
function togglePassword(id, button) {
    const input = document.getElementById(id);

    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = 'Sembunyikan';
    } else {
        input.type = 'password';
        button.textContent = 'Lihat';
    }
}
</script>

</body>
</html>
