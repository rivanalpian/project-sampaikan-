<?php
require_once __DIR__ . '/../includes/auth-check.php';
alihkan_jika_login();

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim(input('email')));

    $stmt = $koneksi->prepare('SELECT id, password, role, status_akun FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || !password_verify(input('password'), $user['password'])) {
        $error = 'Email atau password salah.';
    } elseif ($user['status_akun'] !== 'aktif') {
        $error = 'Akun Anda dinonaktifkan. Hubungi admin.';
    } else {
        session_regenerate_id(true);   // cegah pembajakan session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        alihkan('../' . $user['role'] . '/dashboard.php');
    }
}

$judul_halaman = 'Masuk';
require __DIR__ . '/../includes/header.php';
?>
<main>
    <h1>Masuk ke SAMPAIKAN</h1>
    <?php if (isset($_GET['daftar'])): ?><p class="alert alert-ok">Pendaftaran berhasil. Silakan masuk.</p><?php endif; ?>
    <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <p><label>Email<br><input type="email" name="email" value="<?= e($email) ?>" required></label></p>
        <p><label>Password<br><input type="password" name="password" required></label></p>
        <button type="submit">Masuk</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
