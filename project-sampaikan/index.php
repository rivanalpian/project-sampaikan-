<?php
// Landing page SAMPAIKAN
require_once __DIR__ . '/includes/auth-check.php';

// Kategori diambil langsung dari database
$kategori = $koneksi->query('SELECT nama_kategori FROM kategori ORDER BY id');

$sudah_login = isset($_SESSION['user_id']);
$tujuan = $sudah_login ? $_SESSION['role'] . '/dashboard.php' : 'auth/register.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAMPAIKAN - Aspirasi dan Pengaduan Kampus</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=5">
    <link rel="stylesheet" href="assets/css/landing.css?v=6">
</head>
<body class="landing">
<header class="nav">
    <a class="brand" href="index.php">SAMPAIKAN</a>
    <nav>
        <?php if ($sudah_login): ?>
            <a class="btn" href="<?= e($tujuan) ?>">Buka dashboard</a>
        <?php else: ?>
            <a href="auth/login.php">Masuk</a>
            <a class="btn" href="auth/register.php">Daftar</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <section class="hero">
        <div>
            <h1>Ada masalah di kampus? Sampaikan, lalu pantau penanganannya.</h1>
            <p>Sistem Aspirasi, Masukan, Pengaduan, dan Informasi Kampus. Kirim laporan dengan bukti, dapatkan nomor tiket, dan baca tanggapan admin.</p>
            <a class="btn" href="<?= e($tujuan) ?>"><?= $sudah_login ? 'Buka dashboard' : 'Buat akun mahasiswa' ?></a>
            <a class="tautan" href="#alur">Lihat alurnya</a>
        </div>
        <div class="card tiket">
            <small>Contoh tiket</small>
            <h2>SMP-20261226-0001</h2>
            <p>AC ruang kuliah tidak menyala</p>
            <ul>
                <li><span class="badge badge-pending">Pending</span> Laporan sudah masuk</li>
                <li><span class="badge badge-diproses">Diproses</span> Sedang ditangani admin</li>
                <li><span class="badge badge-selesai">Selesai</span> Masalah sudah diselesaikan</li>
            </ul>
        </div>
    </section>

    <section id="alur">
        <h2>Alur pengaduan</h2>
        <ol class="grid alur">
            <li class="card"><h3>Daftar dan masuk</h3><p>Buat akun dengan NIM dan email, lalu lengkapi biodata.</p></li>
            <li class="card"><h3>Tulis laporan</h3><p>Pilih kategori, ceritakan kejadiannya, dan unggah bukti jika ada.</p></li>
            <li class="card"><h3>Admin menindaklanjuti</h3><p>Admin memeriksa laporan, memberi tanggapan, dan memperbarui status.</p></li>
            <li class="card"><h3>Lihat hasilnya</h3><p>Pantau perkembangan dari riwayat pengaduan Anda.</p></li>
        </ol>
    </section>

    <section>
        <h2>Yang bisa Anda laporkan</h2>
        <ul class="kategori">
            <?php foreach ($kategori as $k): ?>
                <li><?= e($k['nama_kategori']) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
</main>
<footer>SAMPAIKAN. Proyek Pemrograman Web Dasar.</footer>
</body>
</html>
