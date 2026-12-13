
<?php
require_once 'config/database.php';

// Mengambil data mobil dari database
$query_mobil = mysqli_query($conn, "
    SELECT id_mobil, nama_mobil, merek, tahun, warna,
           harga_sewa, status_mobil, foto_mobil
    FROM mobil
    ORDER BY id_mobil DESC
");

// Mengambil satu foto mobil untuk banner
$query_hero = mysqli_query($conn, "
    SELECT nama_mobil, foto_mobil
    FROM mobil
    WHERE foto_mobil IS NOT NULL AND foto_mobil != ''
    ORDER BY id_mobil DESC
    LIMIT 1
");

$mobil_unggulan = mysqli_fetch_assoc($query_hero);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rental Mobil | Penyewaan Mobil</title>

    <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="container nav-content">

        <a href="index.php" class="logo">
            RENTAL<span>MOBIL</span>
        </a>

        <nav class="nav-menu">
            <a href="#beranda">Beranda</a>
            <a href="#mobil">Daftar Mobil</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="login.php" class="btn-login">Login</a>
        </nav>

    </div>
</header>

<!-- HERO -->
<section class="hero" id="beranda">
    <div class="container hero-content">

        <div class="hero-text">
            <div class="hero-label">
                SISTEM INFORMASI PENYEWAAN MOBIL
            </div>

            <h1>Temukan Mobil yang Tepat untuk Perjalanan Anda.</h1>

            <p>
                Nikmati kemudahan memilih kendaraan sesuai kebutuhan.
                Lihat pilihan mobil kami dan lakukan pemesanan
                dengan mudah melalui sistem penyewaan mobil.
            </p>

            <a href="#mobil" class="btn-hero">
                Lihat Daftar Mobil →
            </a>
        </div>

        <div class="hero-car">
            <?php if (!empty($mobil_unggulan['foto_mobil'])): ?>

                <img
                    src="<?= e($mobil_unggulan['foto_mobil']); ?>"
                    alt="<?= e($mobil_unggulan['nama_mobil']); ?>"
                >

            <?php else: ?>

                🚘

            <?php endif; ?>
        </div>

    </div>
</section>

<!-- DAFTAR MOBIL -->
<section class="section" id="mobil">
    <div class="container">

        <div class="section-heading">
            <div class="subtitle">PILIHAN KENDARAAN</div>
            <h2>Daftar Mobil Kami</h2>
            <p>
                Temukan kendaraan yang sesuai dengan kebutuhan perjalanan Anda.
            </p>
        </div>

        <div class="car-grid">

            <?php if ($query_mobil && mysqli_num_rows($query_mobil) > 0): ?>

                <?php while ($mobil = mysqli_fetch_assoc($query_mobil)): ?>

                    <?php
                    $status = $mobil['status_mobil'];

                    $class_status = 'status-perawatan';

                    if ($status === 'Tersedia') {
                        $class_status = 'status-tersedia';
                    } elseif ($status === 'Disewa') {
                        $class_status = 'status-disewa';
                    }
                    ?>

                    <div class="car-card">

                        <div class="car-image">

                            <?php if (!empty($mobil['foto_mobil'])): ?>

                                <img
                                    src="<?= e($mobil['foto_mobil']); ?>"
                                    alt="<?= e($mobil['nama_mobil']); ?>"
                                >

                            <?php else: ?>

                                🚗

                            <?php endif; ?>

                        </div>

                        <div class="car-info">

                            <h3><?= e($mobil['nama_mobil']); ?></h3>

                            <div class="car-brand">
                                <?= e($mobil['merek']); ?>
                                <?php if (!empty($mobil['tahun'])): ?>
                                    · <?= e($mobil['tahun']); ?>
                                <?php endif; ?>
                                <?php if (!empty($mobil['warna'])): ?>
                                    · <?= e($mobil['warna']); ?>
                                <?php endif; ?>
                            </div>

                            <div class="car-price">
                                Rp <?= number_format((float)$mobil['harga_sewa'], 0, ',', '.'); ?>
                                <small>/ hari</small>
                            </div>

                            <span class="car-status <?= $class_status; ?>">
                                <?= e($status); ?>
                            </span>

                            <a href="login.php" class="btn-car">
                                Login untuk Menyewa
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-data">
                    Belum ada data mobil yang tersedia untuk ditampilkan.
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<!-- TENTANG DAN KEUNGGULAN -->
<section class="section features" id="tentang">
    <div class="container">

        <div class="section-heading">
            <div class="subtitle">TENTANG LAYANAN KAMI</div>
            <h2>Mengapa Memilih Kami?</h2>
            <p>
                Sistem penyewaan mobil yang membantu pelanggan
                mendapatkan informasi kendaraan dengan lebih mudah.
            </p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">🚘</div>
                <h3>Pilihan Kendaraan</h3>
                <p>
                    Lihat berbagai informasi mobil beserta harga
                    dan status ketersediaannya.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📅</div>
                <h3>Pemesanan Mudah</h3>
                <p>
                    Pelanggan dapat mengajukan pemesanan mobil
                    melalui sistem secara online.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Informasi Terstruktur</h3>
                <p>
                    Informasi pemesanan dan riwayat penyewaan
                    tersimpan dalam sistem.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- AJAKAN LOGIN -->
<section class="cta">
    <div class="container">
        <h2>Siap Memulai Perjalanan Anda?</h2>

        <p>
            Login atau buat akun pelanggan untuk mengajukan pemesanan mobil.
        </p>

        <a href="register.php" class="btn-hero">
            Daftar Akun Sekarang
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        © <?= date('Y'); ?> Sistem Informasi Penyewaan Mobil.
        Seluruh hak cipta dilindungi.
    </div>
</footer>

</body>
</html>
