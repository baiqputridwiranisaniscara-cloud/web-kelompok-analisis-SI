
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Rental Mobil</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-container">

        <!-- BAGIAN KIRI -->
        <div class="auth-visual">

            <div class="brand">RENTAL<span> MOBIL</span></div>

            <div class="visual-content">
                <div class="eyebrow">Bergabung Bersama Kami</div>

                <h1>Mulai Perjalanan Anda dengan Mudah.</h1>

                <p>
                    Buat akun pelanggan untuk melihat pilihan mobil
                    dan menikmati kemudahan layanan penyewaan mobil.
                </p>

                <div class="car-illustration">
                    <img src="assets/images/mobil/register-car.png"
                        alt="Mobil untuk Registrasi">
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
                    <div class="small-title">Buat Akun Baru</div>
                    <h2>Registrasi</h2>
                    <p>Lengkapi formulir berikut untuk membuat akun pelanggan.</p>
                </div>

                <form action="process/proses_register.php" method="POST">

                    <div class="auth-field">
                        <label for="nama_pelanggan">Nama Lengkap</label>
                        <input
                            type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="username">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Buat username"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Masukkan alamat email"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="no_telpon">Nomor Telepon</label>
                        <input
                            type="text"
                            id="no_telpon"
                            name="no_telpon"
                            placeholder="Masukkan nomor telepon"
                            autocomplete="tel"
                            required
                        >
                    </div>

                    <div class="auth-field">
                        <label for="alamat">Alamat</label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            placeholder="Masukkan alamat lengkap"
                            autocomplete="street-address"
                            required
                        ></textarea>
                    </div>

                    <div class="auth-field">
                        <label for="password">Password</label>

                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="password-input"
                                placeholder="Buat password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password', this)"
                            >Lihat</button>
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="konfirmasi_password">Konfirmasi Password</label>

                        <div class="input-wrap">
                            <input
                                type="password"
                                id="konfirmasi_password"
                                name="konfirmasi_password"
                                class="password-input"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('konfirmasi_password', this)"
                            >Lihat</button>
                        </div>
                    </div>

                    <button type="submit" class="auth-button">
                        Daftar Sekarang
                    </button>

                </form>

                <div class="auth-switch">
                    Sudah punya akun?
                    <a href="login.php">Login di sini</a>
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
