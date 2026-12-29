<?php
require_once __DIR__ . '/../includes/admin.php';
$kolom = ['nama_lengkap' => 'Nama lengkap', 'nim' => 'NIM', 'email' => 'Email', 'no_hp' => 'Nomor HP',
    'fakultas' => 'Fakultas', 'program_studi' => 'Program studi', 'angkatan' => 'Angkatan', 'alamat' => 'Alamat'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) input('id');
    if (input('aksi') === 'status') {
        q("UPDATE users SET status_akun = IF(status_akun = 'aktif', 'nonaktif', 'aktif') WHERE id = ? AND role = 'mahasiswa'", [$id]);
        kembali('mahasiswa.php', 'Status akun diubah.');
    }
    $v = [];
    foreach ($kolom as $k => $label) $v[$k] = trim(input($k));
    $angkatanSalah = $v['angkatan'] !== '' && !preg_match('/^(19|20)\d\d$/', $v['angkatan']);
    $baru = input('password_baru');
    if ($v['nama_lengkap'] === '' || $v['nim'] === '' || !filter_var($v['email'], FILTER_VALIDATE_EMAIL)
        || $angkatanSalah || ($baru !== '' && strlen($baru) < 8)) {
        kembali("mahasiswa.php?id=$id", 'Periksa nama, NIM, email, angkatan, dan password (min 8).', 'error');
    }
    // Batas panjang dan format, sama seperti di halaman mahasiswa
    if (!preg_match('/^[A-Za-z0-9.]{5,20}$/', $v['nim']) || mb_strlen($v['nama_lengkap']) > 100 || strlen($v['email']) > 100
        || ($v['no_hp'] !== '' && !preg_match('/^\+?[0-9]{8,15}$/', $v['no_hp']))
        || mb_strlen($v['fakultas']) > 100 || mb_strlen($v['program_studi']) > 100 || strlen($baru) > 72) {
        kembali("mahasiswa.php?id=$id", 'Periksa format NIM, nomor HP, dan panjang isian.', 'error');
    }
    $v['angkatan'] = $v['angkatan'] ?: null;
    try {
        q("UPDATE users SET " . implode(' = ?, ', array_keys($v)) . " = ? WHERE id = ? AND role = 'mahasiswa'",
            [...array_values($v), $id]);
        if ($baru !== '') q("UPDATE users SET password = ? WHERE id = ? AND role = 'mahasiswa'", [password_hash($baru, PASSWORD_DEFAULT), $id]);
    } catch (mysqli_sql_exception $ex) {
        kembali("mahasiswa.php?id=$id", $ex->getCode() === 1062 ? 'NIM atau email sudah dipakai.' : 'Gagal menyimpan.', 'error');
    }
    kembali("mahasiswa.php?id=$id", 'Data mahasiswa disimpan.');
}
$m = q("SELECT * FROM users WHERE id = ? AND role = 'mahasiswa'", [(int) ($_GET['id'] ?? 0)])[0] ?? null;
$cari = cari_get();

buka('Data Mahasiswa');
if ($m): ?>
<form method="post" class="card form">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $m['id'] ?>">
    <?php if ($m['foto_profil']): ?><img class="foto penuh" alt="Foto profil" src="../assets/uploads/profil/<?= e($m['foto_profil']) ?>"><?php endif; ?>
    <p class="penuh">Jenis kelamin: <?= e($m['jenis_kelamin'] ?: '-') ?></p>
    <?php foreach ($kolom as $k => $label): ?>
        <label><?= $label ?><input name="<?= $k ?>" value="<?= e($m[$k]) ?>"></label>
    <?php endforeach; ?>
    <label>Reset password (opsional)<input type="password" name="password_baru" autocomplete="new-password"></label>
    <div class="penuh"><button type="submit">Simpan</button> <a href="mahasiswa.php">Kembali</a></div>
</form>
<?php else: ?>
<section class="card">
    <form class="filter"><input name="cari" placeholder="Cari nama, NIM, atau email" value="<?= e($cari) ?>"><button type="submit">Cari</button></form>
    <div class="table-wrap"><table>
        <tr><th>Nama</th><th>NIM</th><th>Email</th><th>Akun</th><th>Aksi</th></tr>
        <?php foreach (q("SELECT * FROM users WHERE role = 'mahasiswa' AND (nama_lengkap LIKE ? OR nim LIKE ? OR email LIKE ?)
            ORDER BY nama_lengkap", array_fill(0, 3, "%$cari%")) as $r): ?>
        <tr>
            <td><?= e($r['nama_lengkap']) ?></td><td><?= e($r['nim']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['status_akun']) ?></td>
            <td><form method="post" data-konfirmasi="Ubah status akun ini?">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="aksi" value="status">
                <a href="?id=<?= $r['id'] ?>">Detail</a>
                <button type="submit"><?= $r['status_akun'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?></button>
            </form></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</section>
<?php endif; tutup();
