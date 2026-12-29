<?php
require_once __DIR__ . '/../includes/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {       // hapus pengaduan
    csrf_check();
    $id = (int) input('id');
    $p = q('SELECT bukti_file FROM pengaduan WHERE id = ?', [$id]);
    if (!$p) kembali('pengaduan.php', 'Data tidak ditemukan.', 'error');
    q('DELETE FROM pengaduan WHERE id = ?', [$id]);
    if ($p[0]['bukti_file']) @unlink(__DIR__ . '/../assets/uploads/pengaduan/' . basename($p[0]['bukti_file']));
    kembali('pengaduan.php', 'Pengaduan dihapus.');
}

$cari = cari_get();
$status = $_GET['status'] ?? '';
$kat = (int) ($_GET['kategori'] ?? 0);
$sql = 'SELECT p.*, u.nama_lengkap, k.nama_kategori FROM pengaduan p
    JOIN users u ON u.id = p.user_id JOIN kategori k ON k.id = p.kategori_id WHERE 1=1';
$param = [];
if ($cari !== '') {
    $sql .= ' AND (p.judul LIKE ? OR p.nomor_tiket LIKE ? OR u.nama_lengkap LIKE ?)';
    array_push($param, "%$cari%", "%$cari%", "%$cari%");
}
if (in_array($status, ['Pending', 'Diproses', 'Selesai'], true)) { $sql .= ' AND p.status = ?'; $param[] = $status; }
if ($kat) { $sql .= ' AND p.kategori_id = ?'; $param[] = $kat; }
$data = q($sql . ' ORDER BY p.created_at DESC, p.id DESC', $param);

buka('Data Pengaduan'); ?>
<section class="card">
    <form class="filter">
        <input name="cari" placeholder="Cari judul, tiket, atau nama" value="<?= e($cari) ?>">
        <select name="kategori"><option value="">Semua kategori</option>
            <?php foreach (q('SELECT id, nama_kategori FROM kategori') as $k): ?>
                <option value="<?= $k['id'] ?>" <?= $kat == $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status"><option value="">Semua status</option>
            <?php foreach (['Pending', 'Diproses', 'Selesai'] as $s): ?>
                <option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Cari</button>
    </form>
    <?php if (!$data): ?><p class="kosong">Tidak ada data.</p><?php endif; ?>
    <div class="table-wrap"><table>
        <tr><th>Tiket</th><th>Pelapor</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
        <?php foreach ($data as $p): ?>
        <tr>
            <td><?= e($p['nomor_tiket']) ?></td><td><?= e($p['nama_lengkap']) ?></td><td><?= e($p['judul']) ?></td>
            <td><?= e($p['nama_kategori']) ?></td><td><?= badge($p['status']) ?></td>
            <td><form method="post" data-konfirmasi="Hapus pengaduan ini?">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
                <a href="detail-pengaduan.php?id=<?= $p['id'] ?>">Detail</a>
                <button type="submit" class="btn-bahaya">Hapus</button>
            </form></td>
        </tr>
        <?php endforeach; ?>
    </table></div>
</section>
<?php tutup();
