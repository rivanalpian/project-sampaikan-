<?php
require_once __DIR__ . '/../includes/auth-check.php';
alihkan_jika_login();

$error = [];
$nama = $nim = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama     = trim(input('nama'));
    $nim      = trim(input('nim'));
    $email    = strtolower(trim(input('email')));
    $password = input('password');

    // Validasi di server
    if ($nama === '' || mb_strlen($nama) > 100) $error[] = 'Nama wajib diisi, maksimal 100 karakter.';
    if (!preg_match('/^[A-Za-z0-9.]{5,20}$/', $nim)) $error[] = 'NIM harus 5-20 karakter (huruf, angka, atau titik).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) $error[] = 'Email tidak valid.';
    if (strlen($password) < 8 || strlen($password) > 72) $error[] = 'Password harus 8-72 karakter.';
    if ($password !== input('konfirmasi')) $error[] = 'Konfirmasi password tidak sama.';

    if (!$error) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $koneksi->prepare('INSERT INTO users (nama_lengkap, nim, email, password) VALUES (?, ?, ?, ?)');
            $stmt->execute([$nama, $nim, $email, $hash]);
            alihkan('login.php?daftar=1');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {       // data unik sudah dipakai
                $error[] = 'Email atau NIM sudah terdaftar.';
            } else {
                error_log($ex->getMessage());
                $error[] = 'Pendaftaran gagal. Coba lagi.';
            }
        }
    }
}

$judul_halaman = 'Daftar';
require __DIR__ . '/../includes/header.php';
?>
<main>
    <h1>Daftar Akun Mahasiswa</h1>
    <?php foreach ($error as $pesan): ?>
        <p class="alert alert-error"><?= e($pesan) ?></p>
    <?php endforeach; ?>
    <form method="post">
        <?= csrf_field() ?>
        <p><label>Nama lengkap<br><input type="text" name="nama" value="<?= e($nama) ?>" maxlength="100" required></label></p>
        <p><label>NIM<br><input type="text" name="nim" value="<?= e($nim) ?>" maxlength="20" required></label></p>
        <p><label>Email<br><input type="email" name="email" value="<?= e($email) ?>" maxlength="100" required></label></p>
        <p><label>Password (minimal 8 karakter)<br><input type="password" name="password" minlength="8" required></label></p>
        <p><label>Ulangi password<br><input type="password" name="konfirmasi" minlength="8" required></label></p>
        <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
