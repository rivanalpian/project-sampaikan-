<?php
require_once __DIR__ . '/../includes/admin.php';
$a = q('SELECT * FROM users WHERE id = ?', [$user['id']])[0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim(input('nama'));
    $email = strtolower(trim(input('email')));
    $baru = input('password_baru');
    if (!password_verify(input('password_lama'), $a['password'])) kembali('pengaturan.php', 'Password lama salah.', 'error');
    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || ($baru !== '' && strlen($baru) < 8))
        kembali('pengaturan.php', 'Periksa nama, email, dan password baru (min 8).', 'error');
    try {
        q('UPDATE users SET nama_lengkap = ?, email = ?, password = ? WHERE id = ?',
            [$nama, $email, $baru !== '' ? password_hash($baru, PASSWORD_DEFAULT) : $a['password'], $user['id']]);
    } catch (mysqli_sql_exception $ex) {
        kembali('pengaturan.php', 'Email sudah dipakai.', 'error');
    }
    kembali('pengaturan.php', 'Pengaturan disimpan.');
}
buka('Pengaturan'); ?>
<form method="post" class="card form">
    <?= csrf_field() ?>
    <label>Nama<input name="nama" value="<?= e($a['nama_lengkap']) ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($a['email']) ?>" required></label>
    <label>Password lama<input type="password" name="password_lama" required></label>
    <label>Password baru (opsional)<input type="password" name="password_baru"></label>
    <div class="penuh"><button type="submit">Simpan</button></div>
</form>
<?php tutup();
