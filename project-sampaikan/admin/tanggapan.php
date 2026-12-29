<?php
require_once __DIR__ . '/../includes/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $isi = trim(input('isi'));
    if ($isi === '') kembali('tanggapan.php', 'Tanggapan tidak boleh kosong.', 'error');
    // Hanya tanggapan milik sendiri yang bisa diubah
    q('UPDATE tanggapan SET isi_tanggapan = ? WHERE id = ? AND admin_id = ?', [$isi, (int) input('id'), $user['id']]);
    kembali('tanggapan.php', 'Tanggapan diperbarui.');
}
$edit = q('SELECT * FROM tanggapan WHERE id = ? AND admin_id = ?', [(int) ($_GET['edit'] ?? 0), $user['id']])[0] ?? null;

buka('Tanggapan'); ?>
<?php if ($edit): ?>
<form method="post" class="card" style="margin-bottom:16px">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $edit['id'] ?>">
    <label>Edit tanggapan<textarea name="isi" rows="4" required><?= e($edit['isi_tanggapan']) ?></textarea></label>
    <button type="submit">Simpan</button> <a href="tanggapan.php">Batal</a>
</form>
<?php endif; ?>
<section class="card">
<form class="filter"><input name="cari" placeholder="Cari tiket atau isi tanggapan" value="<?= e(cari_get()) ?>"><button type="submit">Cari</button></form>
<div class="table-wrap"><table>
    <tr><th>Tiket</th><th>Tanggapan</th><th>Admin</th><th>Waktu</th><th>Aksi</th></tr>
    <?php foreach (q('SELECT t.*, p.nomor_tiket, u.nama_lengkap FROM tanggapan t
        JOIN pengaduan p ON p.id = t.pengaduan_id JOIN users u ON u.id = t.admin_id
        WHERE p.nomor_tiket LIKE ? OR t.isi_tanggapan LIKE ? ORDER BY t.id DESC',
        ['%' . cari_get() . '%', '%' . cari_get() . '%']) as $t): ?>
    <tr>
        <td><a href="detail-pengaduan.php?id=<?= $t['pengaduan_id'] ?>"><?= e($t['nomor_tiket']) ?></a></td>
        <td style="white-space:normal;min-width:240px"><?= e($t['isi_tanggapan']) ?></td>
        <td><?= e($t['nama_lengkap']) ?></td><td><?= e($t['created_at']) ?></td>
        <td><?php if ($t['admin_id'] == $user['id']): ?><a href="?edit=<?= $t['id'] ?>">Edit</a><?php endif; ?></td>
    </tr>
    <?php endforeach; ?>
</table></div></section>
<?php tutup();
