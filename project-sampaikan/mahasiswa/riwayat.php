<?php
require_once __DIR__ . '/../includes/auth-check.php';
$user = wajib_login('mahasiswa');

$cari = is_string($_GET['cari'] ?? '') ? trim($_GET['cari'] ?? '') : '';
$status = $_GET['status'] ?? '';
$kat = (int) ($_GET['kategori'] ?? 0);

// Susun filter. Nilai selalu dikirim lewat prepared statement.
$sql = 'SELECT p.*, k.nama_kategori FROM pengaduan p JOIN kategori k ON k.id = p.kategori_id WHERE p.user_id = ?';
$param = [$user['id']];
if ($cari !== '') {
    $sql .= ' AND (p.judul LIKE ? OR p.nomor_tiket LIKE ?)';
    array_push($param, "%$cari%", "%$cari%");
}
if (in_array($status, ['Pending', 'Diproses', 'Selesai'], true)) { $sql .= ' AND p.status = ?'; $param[] = $status; }
if ($kat) { $sql .= ' AND p.kategori_id = ?'; $param[] = $kat; }

$stmt = $koneksi->prepare($sql . ' ORDER BY p.created_at DESC, p.id DESC');
$stmt->execute($param);
$data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$kategori = $koneksi->query('SELECT id, nama_kategori FROM kategori ORDER BY id');

$judul_halaman = 'Riwayat Pengaduan';
$pakai_sidebar = true;
require __DIR__ . '/../includes/header.php';
?>
<main class="content">
    <?php require __DIR__ . '/../includes/topbar.php'; ?>
    <section class="card">
        <form class="filter">
            <input name="cari" placeholder="Cari judul atau tiket" value="<?= e($cari) ?>">
            <select name="kategori"><option value="">Semua kategori</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= (int) $k['id'] ?>" <?= $kat == $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status"><option value="">Semua status</option>
                <?php foreach (['Pending', 'Diproses', 'Selesai'] as $s): ?>
                    <option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Cari</button>
        </form>
        <?php if (!$data): ?><p class="kosong">Tidak ada pengaduan yang sesuai.</p><?php else: ?>
        <div class="table-wrap"><table>
            <tr><th>Tiket</th><th>Judul</th><th>Kategori</th><th>Diajukan</th><th>Status</th><th></th></tr>
            <?php foreach ($data as $p): ?>
                <tr>
                    <td><?= e($p['nomor_tiket']) ?></td>
                    <td><?= e($p['judul']) ?></td>
                    <td><?= e($p['nama_kategori']) ?></td>
                    <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                    <td><span class="badge badge-<?= strtolower($p['status']) ?>"><?= e($p['status']) ?></span></td>
                    <td><a href="detail-pengaduan.php?id=<?= (int) $p['id'] ?>">Detail</a></td>
                </tr>
            <?php endforeach; ?>
        </table></div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
