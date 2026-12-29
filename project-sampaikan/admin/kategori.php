<?php
require_once __DIR__ . '/../includes/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) input('id');
    $nama = trim(input('nama'));
    $desk = trim(input('deskripsi'));
    try {
        if (input('aksi') === 'hapus') {
            q('DELETE FROM kategori WHERE id = ?', [$id]);
        } elseif ($nama === '' || mb_strlen($nama) > 100) {
            kembali('kategori.php', 'Nama kategori wajib diisi (maks 100).', 'error');
        } elseif ($id) {
            q('UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?', [$nama, $desk, $id]);
        } else {
            q('INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)', [$nama, $desk]);
        }
    } catch (mysqli_sql_exception $ex) {
        $pesan = [1062 => 'Nama kategori sudah ada.', 1451 => 'Kategori masih dipakai pengaduan.'];
        kembali('kategori.php', $pesan[$ex->getCode()] ?? 'Gagal menyimpan.', 'error');
    }
    kembali('kategori.php', 'Berhasil.');
}
$edit = q('SELECT * FROM kategori WHERE id = ?', [(int) ($_GET['edit'] ?? 0)])[0] ?? null;

buka('Kategori Pengaduan'); ?>
<form method="post" class="card form" style="margin-bottom:16px">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
    <label>Nama kategori<input name="nama" maxlength="100" value="<?= e($edit['nama_kategori'] ?? '') ?>" required></label>
    <label>Deskripsi<input name="deskripsi" value="<?= e($edit['deskripsi'] ?? '') ?>"></label>
    <div class="penuh"><button type="submit"><?= $edit ? 'Simpan perubahan' : 'Tambah kategori' ?></button>
        <?php if ($edit): ?><a href="kategori.php">Batal</a><?php endif; ?></div>
</form>
<section class="card">
<form class="filter"><input name="cari" placeholder="Cari nama atau deskripsi" value="<?= e(cari_get()) ?>"><button type="submit">Cari</button></form>
<div class="table-wrap"><table>
    <tr><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr>
    <?php foreach (q('SELECT * FROM kategori WHERE nama_kategori LIKE ? OR deskripsi LIKE ? ORDER BY id',
        ['%' . cari_get() . '%', '%' . cari_get() . '%']) as $k): ?>
    <tr>
        <td><?= e($k['nama_kategori']) ?></td><td><?= e($k['deskripsi']) ?></td>
        <td><form method="post" data-konfirmasi="Hapus kategori ini?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $k['id'] ?>"><input type="hidden" name="aksi" value="hapus">
            <a href="?edit=<?= $k['id'] ?>">Edit</a> <button type="submit" class="btn-bahaya">Hapus</button>
        </form></td>
    </tr>
    <?php endforeach; ?>
</table></div></section>
<?php tutup();
