<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/upload.php';
$user = wajib_login('mahasiswa');

// Selalu pakai id dari session, sehingga hanya profil sendiri yang bisa diubah
$stmt = $koneksi->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user['id']]);
$u = $stmt->get_result()->fetch_assoc();
$error = [];
$label = ['nama_lengkap' => 'Nama lengkap', 'email' => 'Email', 'no_hp' => 'Nomor HP',
    'fakultas' => 'Fakultas', 'program_studi' => 'Program studi', 'angkatan' => 'Angkatan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (array_merge(array_keys($label), ['jenis_kelamin', 'alamat']) as $k) $u[$k] = trim(input($k));

    if ($u['nama_lengkap'] === '' || mb_strlen($u['nama_lengkap']) > 100) $error[] = 'Nama wajib diisi (maks 100).';
    if (!filter_var($u['email'], FILTER_VALIDATE_EMAIL) || strlen($u['email']) > 100) $error[] = 'Email tidak valid.';
    if ($u['no_hp'] !== '' && !preg_match('/^\+?[0-9]{8,15}$/', $u['no_hp'])) $error[] = 'Nomor HP tidak valid.';
    if (mb_strlen($u['fakultas']) > 100 || mb_strlen($u['program_studi']) > 100) $error[] = 'Fakultas dan prodi maksimal 100 karakter.';
    if ($u['angkatan'] !== '' && (!ctype_digit($u['angkatan']) || $u['angkatan'] < 1990 || $u['angkatan'] > date('Y'))) $error[] = 'Angkatan tidak valid.';
    if (!in_array($u['jenis_kelamin'], ['', 'Laki-laki', 'Perempuan'], true)) $error[] = 'Jenis kelamin tidak valid.';

    // Ganti password bersifat opsional
    $hash = $u['password'];
    $baru = input('password_baru');
    if ($baru !== '') {
        if (!password_verify(input('password_lama'), $u['password'])) $error[] = 'Password lama salah.';
        elseif (strlen($baru) < 8 || strlen($baru) > 72) $error[] = 'Password baru harus 8-72 karakter.';
        else $hash = password_hash($baru, PASSWORD_DEFAULT);
    }
    $foto = $error ? null : simpan_upload('foto', 'profil', TIPE_GAMBAR, $error);

    if (!$error) {
        try {
            // NIM sengaja tidak ikut diubah
            $stmt = $koneksi->prepare('UPDATE users SET nama_lengkap=?, email=?, no_hp=?, fakultas=?, program_studi=?,
                angkatan=?, jenis_kelamin=?, alamat=?, password=?, foto_profil=? WHERE id=?');
            $stmt->execute([$u['nama_lengkap'], strtolower($u['email']), $u['no_hp'], $u['fakultas'], $u['program_studi'],
                $u['angkatan'] ?: null, $u['jenis_kelamin'] ?: null, $u['alamat'], $hash, $foto ?: $u['foto_profil'], $user['id']]);
            alihkan('profil.php?ok=1');
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            $error[] = $ex->getCode() === 1062 ? 'Email sudah dipakai.' : 'Profil gagal disimpan.';
        }
    }
}

$judul_halaman = 'Profil Saya';
$pakai_sidebar = true;
require __DIR__ . '/../includes/header.php';
?>
<main class="content">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <?php if (isset($_GET['ok'])): ?><p class="alert alert-ok">Profil tersimpan.</p><?php endif; ?>
    <?php foreach ($error as $pesan): ?><p class="alert alert-error"><?= e($pesan) ?></p><?php endforeach; ?>
    <form method="post" enctype="multipart/form-data" class="card form">
        <?= csrf_field() ?>
        <div class="penuh">
            <?php if ($u['foto_profil']): ?><img class="foto" alt="Foto profil" src="../assets/uploads/profil/<?= e($u['foto_profil']) ?>"><?php endif; ?>
            <label>Foto profil (JPG/PNG, maks 2 MB)<input type="file" name="foto" accept=".jpg,.jpeg,.png"></label>
        </div>
        <label>NIM (hanya bisa diubah admin)<input value="<?= e($u['nim']) ?>" disabled></label>
        <?php foreach ($label as $k => $teks): ?>
            <label><?= $teks ?><input name="<?= $k ?>" value="<?= e($u[$k]) ?>"></label>
        <?php endforeach; ?>
        <label>Jenis kelamin<select name="jenis_kelamin">
            <?php foreach (['', 'Laki-laki', 'Perempuan'] as $j): ?>
                <option value="<?= $j ?>" <?= (string) $u['jenis_kelamin'] === $j ? 'selected' : '' ?>><?= $j ?: 'Pilih' ?></option>
            <?php endforeach; ?>
        </select></label>
        <label class="penuh">Alamat<textarea name="alamat" rows="3"><?= e($u['alamat']) ?></textarea></label>
        <label>Password lama<input type="password" name="password_lama" autocomplete="current-password"></label>
        <label>Password baru (kosongkan jika tidak diganti)<input type="password" name="password_baru" autocomplete="new-password"></label>
        <div class="penuh"><button type="submit">Simpan profil</button></div>
    </form>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
